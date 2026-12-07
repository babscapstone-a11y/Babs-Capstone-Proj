<?php

namespace App\Support;

use App\Models\Customer;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * One login per account: users.current_session_id names the session the account is signed
 * in on, and a login from anywhere else is refused while that session is still alive.
 *
 * "Alive" = its row is still in the sessions table (logging out deletes it) and it was used
 * within the session lifetime (SESSION_LIFETIME, 10 minutes), so a browser that was simply
 * closed without logging out frees the account once its session expires.
 */
class SingleSession
{
    public const IN_USE_MESSAGE = 'This account is already logged in on another device. '
        . 'Log out there first.';

    /** The `users` row behind a signed-in staff member or customer. */
    public static function accountId(Authenticatable $user): int
    {
        return $user instanceof Customer ? (int) $user->user_id : (int) $user->getAuthIdentifier();
    }

    /** The session the account is currently signed in on, if any. */
    public static function ownerOf(Authenticatable $user): ?string
    {
        return DB::table('users')->where('id', self::accountId($user))->value('current_session_id');
    }

    /**
     * Is that session still alive: not expired, and still signed in to this account?
     *
     * A session row can outlive its login. If a page was checking for updates while the
     * user logged out, that check's reply can hand the browser back its old session id,
     * and the browser then re-creates that row as a signed-out (guest) session. Counting
     * the row alone would then lock the account out for the whole session lifetime.
     */
    public static function isAlive(?string $sessionId, Authenticatable $user): bool
    {
        if (! $sessionId) {
            return false;
        }

        $payload = DB::table(config('session.table', 'sessions'))
            ->where('id', $sessionId)
            ->where('last_activity', '>=', now()->subMinutes((int) config('session.lifetime'))->getTimestamp())
            ->value('payload');

        return $payload !== null && self::isSignedInAs($payload, $user);
    }

    /** Does this stored session payload still hold the login for $user? */
    private static function isSignedInAs(string $payload, Authenticatable $user): bool
    {
        $guard = Auth::guard($user instanceof Customer ? 'customer' : 'staff');

        try {
            $data = base64_decode($payload);
            if (config('session.encrypt')) {
                $data = app('encrypter')->decrypt($data, false);
            }
            $values = json_decode($data, true);
            if (! is_array($values)) {
                $values = @unserialize($data, ['allowed_classes' => false]);
            }
        } catch (\Throwable) {
            $values = null;
        }

        // If the payload can't be read, keep the old rule and treat the session as signed in
        if (! is_array($values)) {
            return true;
        }

        return (string) ($values[$guard->getName()] ?? '') === (string) $user->getAuthIdentifier();
    }

    /** Is the account signed in on a live session other than this one? */
    public static function isInUseElsewhere(Authenticatable $user, string $currentSessionId): bool
    {
        $owner = self::ownerOf($user);

        return $owner !== null && $owner !== $currentSessionId && self::isAlive($owner, $user);
    }

    /** Record this session as the one the account is signed in on. */
    public static function claim(Authenticatable $user, string $sessionId): void
    {
        DB::table('users')->where('id', self::accountId($user))->update(['current_session_id' => $sessionId]);
    }

    /** Free the account on logout (only if this session still owns it). */
    public static function release(Authenticatable $user, string $sessionId): void
    {
        DB::table('users')
            ->where('id', self::accountId($user))
            ->where('current_session_id', $sessionId)
            ->update(['current_session_id' => null]);
    }
}
