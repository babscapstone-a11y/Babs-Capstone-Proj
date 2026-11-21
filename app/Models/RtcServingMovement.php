<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One change to a dish's RTC servings caused by an order: "used" when the kitchen starts
 * preparing it, "returned" when the kitchen reverts it — with the servings before and after
 * (e.g. Menudo 35 → 25 for an order of 10).
 */
class RtcServingMovement extends Model
{
    protected $fillable = [
        'menu_item_id', 'order_id', 'movement_type', 'servings',
        'previous_servings', 'new_servings', 'recorded_by',
    ];

    protected $casts = [
        'servings'          => 'integer',
        'previous_servings' => 'decimal:4',
        'new_servings'      => 'decimal:4',
    ];

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    /** Records one movement; $before is the servings right before the change */
    public static function record(MenuItem $menuItem, ?Order $order, string $type, int $servings, float $before): self
    {
        return self::create([
            'menu_item_id'      => $menuItem->id,
            'order_id'          => $order?->id,
            'movement_type'     => $type,
            'servings'          => $servings,
            'previous_servings' => $before,
            'new_servings'      => $type === 'used' ? $before - $servings : $before + $servings,
            'recorded_by'       => auth()->id(),
        ]);
    }
}
