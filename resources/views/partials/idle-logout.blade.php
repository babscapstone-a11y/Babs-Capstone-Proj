{{--
    Inactivity logout: signs the user out after SESSION_LIFETIME minutes with no clicks,
    typing, scrolling or touches. Background update checks don't count as activity.
    Activity in any open tab keeps every tab signed in.
--}}
@if((auth('staff')->check() || auth('customer')->check()) && ! request()->routeIs('checkout.qrph.show'))
<form method="POST" action="{{ route('logout') }}" id="idleLogoutForm" hidden>
    @csrf
</form>
<div id="idleWarning" role="alertdialog" aria-live="assertive" aria-labelledby="idleWarningText"
     style="position:fixed;inset:0;z-index:99999;background:rgba(17,24,39,.55);display:none;align-items:center;justify-content:center;padding:16px;">
    <div style="background:#fff;border-radius:14px;max-width:360px;width:100%;padding:1.5rem;text-align:center;box-shadow:0 20px 50px rgba(0,0,0,.25);font-family:inherit;">
        <div style="font-size:1.05rem;font-weight:700;color:#111827;margin-bottom:.5rem;">Are you still there?</div>
        <p id="idleWarningText" style="font-size:.9rem;color:#4B5563;margin:0 0 1.1rem;">
            You'll be logged out in <strong id="idleCountdown">60</strong> seconds because of inactivity.
        </p>
        <button type="button" id="idleStayBtn"
                style="background:#DC2626;color:#fff;border:none;border-radius:10px;padding:.6rem 1.2rem;font-weight:700;cursor:pointer;">
            Stay Logged In
        </button>
    </div>
</div>
<script>
(function () {
    const LIMIT_MS = {{ (int) config('session.lifetime') }} * 60 * 1000;
    const WARN_MS = Math.min(60 * 1000, LIMIT_MS / 2);
    const KEY = 'babs:lastActivity';
    const warning = document.getElementById('idleWarning');
    const countdown = document.getElementById('idleCountdown');
    const form = document.getElementById('idleLogoutForm');
    let lastActivity = Date.now();
    let lastSaved = 0;
    let loggingOut = false;

    // The overlay uses display:flex, which would override the hidden attribute
    function showWarning(on) { warning.style.display = on ? 'flex' : 'none'; }

    // The latest activity in this tab or any other open tab of the site
    function latest() {
        try {
            const shared = Number(localStorage.getItem(KEY)) || 0;
            if (shared > lastActivity) lastActivity = shared;
        } catch (e) {}
        return lastActivity;
    }

    function markActive() {
        if (loggingOut) return;
        lastActivity = Date.now();
        showWarning(false);
        // Share it with other tabs, at most every few seconds
        if (lastActivity - lastSaved > 5000) {
            lastSaved = lastActivity;
            try { localStorage.setItem(KEY, String(lastActivity)); } catch (e) {}
        }
    }

    function check() {
        if (loggingOut) return;
        const idle = Date.now() - latest();
        if (idle >= LIMIT_MS) {
            loggingOut = true;
            // Sent in the background so a session that already expired on the server
            // (e.g. after the device slept) still lands on the login page, not a 419 error
            fetch(form.action, { method: 'POST', body: new FormData(form), credentials: 'same-origin' })
                .catch(function () {})
                .finally(function () { window.location.href = @json(route('login', ['idle' => 1])); });
        } else if (idle >= LIMIT_MS - WARN_MS) {
            countdown.textContent = Math.ceil((LIMIT_MS - idle) / 1000);
            showWarning(true);
        } else {
            showWarning(false);
        }
    }

    // Only real input counts; mouse movement over the warning itself doesn't dismiss it
    ['mousedown', 'keydown', 'scroll', 'touchstart', 'wheel'].forEach(function (type) {
        window.addEventListener(type, markActive, { capture: true, passive: true });
    });
    window.addEventListener('mousemove', function (e) {
        if (warning.style.display === 'none') markActive();
    }, { passive: true });
    document.getElementById('idleStayBtn').addEventListener('click', markActive);

    markActive();
    setInterval(check, 1000);
    // Timers pause in background tabs and on sleeping devices, so check again on return
    document.addEventListener('visibilitychange', function () { if (!document.hidden) check(); });
})();
</script>
@endif
