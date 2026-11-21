<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateOrderKitchenStatusRequest;
use App\Models\InventoryItem;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderStatus;
use App\Models\RtcServingMovement;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KitchenController extends Controller
{
    /**
     * GET /kitchen — Kanban board shell. Order data is fetched client-side via orders().
     */
    public function index(): View
    {
        return view('kitchen.index');
    }

    /**
     * GET /kitchen/orders — JSON poll endpoint feeding both the board cards and the
     * detail modal (single payload, no separate per-order show endpoint).
     */
    public function orders(): JsonResponse
    {
        // Backup for the scheduler: drop prepared online orders nobody picked up by closing time
        Order::cancelUnclaimedPickupsThrottled();

        $orders =Order::with(['orderStatus', 'customer', 'walkInOrder.placedBy', 'onlineOrder', 'details.menuItem'])
            ->where(function ($query) {
                $query->whereHas('orderStatus', function ($q) {
                    $q->whereIn('status_name', ['Pending', 'Preparing', 'Ready']);
                })->orWhere(function ($q) {
                    // The kitchen's own job ends at "Ready" — these are orders
                    // the food server has since served/packaged (or, in the
                    // rare case a cashier collected payment before that
                    // handoff, gone straight to Completed), kept visible in
                    // today's "Served" column for reference.
                    $q->whereHas('orderStatus', fn ($sq) => $sq->whereIn('status_name', ['Served', 'Packaged', 'Completed']))
                      ->where(function ($dateQ) {
                          $dateQ->whereDate('handed_off_at', today())
                                ->orWhereDate('created_at', today());
                      });
                });
            })
            // Online pre-orders stay invisible to the kitchen until a cashier
            // has verified the down-payment and approved them (Module 23).
            ->releasedToKitchen()
            // First come, first served: the oldest order sits at the top of each column and
            // newer orders join at the bottom (Pending · Online is re-sorted by pickup time)
            ->orderBy('created_at')
            ->get()
            ->map(fn (Order $order) => $this->serializeOrder($order));

        return response()->json([
            'orders'      => $orders,
            'server_time' => now()->toIso8601String(),
        ]);
    }

    /**
     * PATCH /kitchen/orders/{order}/status — the only mutation endpoint. Kitchen staff
     * may only move an order through the sequential Pending→Preparing→Ready
     * chain; they cannot edit customer info or ordered items. "Ready" is as
     * far as the kitchen goes — from there the food server takes over
     * (Module 20's serve()/package()) to move it to Served/Packaged.
     */
    public function updateStatus(UpdateOrderKitchenStatusRequest $request, Order $order): JsonResponse
    {
        $order->load('orderStatus');
        $currentStatus = $order->status_name;
        $requestedStatus = $request->status;

        $allowed = UpdateOrderKitchenStatusRequest::ALLOWED_TRANSITIONS[$currentStatus] ?? null;

        if ($allowed !== $requestedStatus) {
            return response()->json([
                'message' => "Cannot move order #{$order->order_number} from {$currentStatus} to {$requestedStatus}.",
            ], 422);
        }

        $newStatus = OrderStatus::where('status_name', $requestedStatus)->firstOrFail();

        // Starting to prepare an order is the moment RTC stock actually gets
        // consumed — mirrors the manual raw→RTC conversion pattern, just
        // triggered automatically by this status move instead of a staff form.
        if ($currentStatus === 'Pending' && $requestedStatus === 'Preparing') {
            $error = $this->deductRtcStockForOrder($order, $newStatus);

            if ($error) {
                return response()->json(['message' => $error], 422);
            }
        } elseif ($requestedStatus === 'Ready') {
            // "Ready" is the kitchen's hand-off signal to the food server
            // (Module 20). Stamped separately from created_at so the
            // food-server board can measure "waiting since ready" without
            // including kitchen prep time.
            $order->update(['order_status_id' => $newStatus->id, 'ready_at' => now()]);

            // Marking the whole order ready also marks any item not yet ticked off as done
            $order->details()->whereNull('prepared_at')->update(['prepared_at' => now()]);
        } else {
            $order->update(['order_status_id' => $newStatus->id]);
        }

        $order->refresh()->load(['orderStatus', 'customer', 'walkInOrder.placedBy', 'details.menuItem']);

        return response()->json([
            'message' => "Order #{$order->order_number} has been marked as {$order->kitchen_status_label}.",
            'order'   => $this->serializeOrder($order),
        ]);
    }

    /**
     * Sequential reverse-transition whitelist for undoing a misclicked status
     * change — the mirror image of UpdateOrderKitchenStatusRequest::ALLOWED_TRANSITIONS.
     */
    private const REVERT_TRANSITIONS = [
        'Preparing'  => 'Pending',
        'Ready'      => 'Preparing',
    ];

    /**
     * PATCH /kitchen/orders/{order}/revert — steps a misclicked order back one
     * status. Blocked once the food server has already served/packaged it or
     * the cashier has taken payment, since those hand-offs shouldn't be undone
     * from the kitchen board.
     */
    public function revertStatus(Order $order): JsonResponse
    {
        $order->load('orderStatus');
        $currentStatus = $order->status_name;
        $previousStatus = self::REVERT_TRANSITIONS[$currentStatus] ?? null;

        if (! $previousStatus) {
            return response()->json([
                'message' => "Order #{$order->order_number} has no earlier status to revert to.",
            ], 422);
        }

        if ($order->handed_off_at || $order->payment_status === 'paid') {
            return response()->json([
                'message' => "Order #{$order->order_number} has already been handed off / paid and can no longer be reverted.",
            ], 422);
        }

        $previous = OrderStatus::where('status_name', $previousStatus)->firstOrFail();

        if ($currentStatus === 'Preparing') {
            // Undoing "Start Preparing" means the RTC stock deducted for it
            // never should have left inventory — give it back.
            $this->restoreRtcStockForOrder($order);
            $order->update(['order_status_id' => $previous->id]);

            // Back to not started, so no item is done yet
            $order->details()->update(['prepared_at' => null]);
        } elseif ($currentStatus === 'Ready') {
            // Mirrors the ready_at stamp set when moving into Ready.
            $order->update(['order_status_id' => $previous->id, 'ready_at' => null]);
        } else {
            $order->update(['order_status_id' => $previous->id]);
        }

        $order->refresh()->load(['orderStatus', 'customer', 'walkInOrder.placedBy', 'details.menuItem']);

        return response()->json([
            'message' => "Order #{$order->order_number} reverted to {$order->kitchen_status_label}.",
            'order'   => $this->serializeOrder($order),
        ]);
    }

    /**
     * PATCH /kitchen/orders/{order}/items/{detail}/done — ticks one ordered item
     * off as done (or back to cooking if it was ticked by mistake). Only while
     * the order is being prepared; the order itself still moves to Ready with
     * its own button.
     */
    public function toggleItemDone(Order $order, OrderDetail $detail): JsonResponse
    {
        $order->load('orderStatus');

        if ((int) $detail->order_id !== (int) $order->id) {
            abort(404);
        }

        if ($order->status_name !== 'Preparing') {
            return response()->json([
                'message' => "Items can only be marked done while Order #{$order->order_number} is being prepared.",
            ], 422);
        }

        $detail->update(['prepared_at' => $detail->prepared_at ? null : now()]);

        $order->refresh()->load(['orderStatus', 'customer', 'walkInOrder.placedBy', 'details.menuItem']);

        return response()->json([
            'message' => $detail->prepared_at
                ? "{$detail->item_name} is done."
                : "{$detail->item_name} is back to cooking.",
            'order'   => $this->serializeOrder($order),
        ]);
    }

    /** Minutes added to an order's prep estimate per "Extend Prep Time" click. */
    private const PREP_EXTENSION_STEP_MINUTES = 10;

    /** Upper bound on how far one order's estimate can be pushed back. */
    private const MAX_EXTRA_PREP_MINUTES = 120;

    /**
     * PATCH /kitchen/orders/{order}/extend-prep — pushes an order's estimated
     * completion time back by a fixed step, for tickets running behind. The
     * customer's order-tracking page picks this up on its next status poll
     * since it's read straight off Order::estimated_completion.
     */
    public function extendPrepTime(Order $order): JsonResponse
    {
        $order->load('orderStatus');

        if (! $order->canExtendPrepTime()) {
            return response()->json([
                'message' => "Order #{$order->order_number} is no longer being prepared, so its prep time can't be extended.",
            ], 422);
        }

        if ($order->extra_prep_minutes >= self::MAX_EXTRA_PREP_MINUTES) {
            return response()->json([
                'message' => "Order #{$order->order_number} has already been extended by the maximum of " . self::MAX_EXTRA_PREP_MINUTES . ' minutes.',
            ], 422);
        }

        $order->update([
            'extra_prep_minutes' => min(
                $order->extra_prep_minutes + self::PREP_EXTENSION_STEP_MINUTES,
                self::MAX_EXTRA_PREP_MINUTES,
            ),
        ]);

        $order->refresh()->load(['orderStatus', 'customer', 'walkInOrder.placedBy', 'details.menuItem']);

        return response()->json([
            'message' => "Order #{$order->order_number}'s prep time was extended by " . self::PREP_EXTENSION_STEP_MINUTES . ' minutes.',
            'order'   => $this->serializeOrder($order),
        ]);
    }

    /**
     * Reverses deductRtcStockForOrder(): gives back RTC servings (or, for a
     * stock-linked beverage, the pieces taken from its stock item) for every
     * order detail that was actually deducted (rtc_deducted_at set) and
     * clears that stamp, inside a lock so it can't race a concurrent
     * "start preparing" on the same menu items.
     */
    private function restoreRtcStockForOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            $details = $lockedOrder->details()->whereNotNull('rtc_deducted_at')->get();

            if ($details->isEmpty()) {
                return;
            }

            $quantityByMenuItem = $details->groupBy('menu_item_id')
                ->map(fn ($group) => $group->sum('quantity'));

            $menuItems = MenuItem::whereIn('id', $quantityByMenuItem->keys())
                ->lockForUpdate()
                ->with(['rtcStock' => fn ($q) => $q->lockForUpdate(), 'beverageStock'])
                ->get()
                ->keyBy('id');

            foreach ($quantityByMenuItem as $menuItemId => $qty) {
                $menuItem = $menuItems->get($menuItemId);

                if (! $menuItem) {
                    continue;
                }

                // A stock-linked beverage gives its pieces back to that stock item
                if ($menuItem->isBeverageTracked()) {
                    InventoryItem::whereKey($menuItem->beverageStock->inventory_item_id)->lockForUpdate()->first()
                        ?->increment('quantity', $qty);

                    continue;
                }

                if ($menuItem->rtcStock) {
                    $before = (float) $menuItem->rtcStock->servings;
                    $menuItem->rtcStock->increment('servings', $qty);
                    RtcServingMovement::record($menuItem, $lockedOrder, 'returned', (int) $qty, $before);
                }
            }

            $details->each(fn ($detail) => $detail->update(['rtc_deducted_at' => null]));
        });
    }

    /**
     * Locks the order and every RTC-tracked menu item it references, checks
     * each has enough RTC servings (menu_item_rtc) to cover the order's quantities, then
     * deducts them and advances the order status — all inside one
     * transaction so concurrent "start preparing" clicks can't oversell the
     * same servings. Stock-linked beverages are checked and deducted from
     * their stock item the same way. Returns an error message on insufficient
     * stock, or null on success.
     */
    private function deductRtcStockForOrder(Order $order, OrderStatus $newStatus): ?string
    {
        return DB::transaction(function () use ($order, $newStatus) {
            $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            $details     = $lockedOrder->details()->get();

            $quantityByMenuItem = $details->groupBy('menu_item_id')
                ->map(fn ($group) => $group->sum('quantity'));

            $menuItems = MenuItem::whereIn('id', $quantityByMenuItem->keys())
                ->lockForUpdate()
                ->with(['rtcStock' => fn ($q) => $q->lockForUpdate(), 'beverageStock'])
                ->get()
                ->keyBy('id');

            foreach ($quantityByMenuItem as $menuItemId => $neededQty) {
                $menuItem = $menuItems->get($menuItemId);

                if (! $menuItem || ! $menuItem->isRtcTracked()) {
                    continue;
                }

                if ($neededQty > $menuItem->available_stock) {
                    return "Not enough RTC stock for {$menuItem->menu_name} (need {$neededQty}, have {$menuItem->available_stock}). Convert more stock before starting this order.";
                }
            }

            // Stock-linked beverages: one order uses one piece. Two drinks can share a stock
            // item, so what's needed is added up per stock item before checking it.
            $beverageNeeds = [];
            foreach ($quantityByMenuItem as $menuItemId => $neededQty) {
                $menuItem = $menuItems->get($menuItemId);

                if ($menuItem && $menuItem->isBeverageTracked()) {
                    $stockId = $menuItem->beverageStock->inventory_item_id;
                    $beverageNeeds[$stockId] = ($beverageNeeds[$stockId] ?? 0) + $neededQty;
                }
            }

            $beverageStock = InventoryItem::whereIn('id', array_keys($beverageNeeds))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($beverageNeeds as $stockId => $neededQty) {
                $stockItem = $beverageStock->get($stockId);
                $have      = (int) floor((float) $stockItem?->quantity);

                if ($neededQty > $have) {
                    return "Not enough stock for {$stockItem?->item_name} (need {$neededQty}, have {$have}). Stock in more before starting this order.";
                }
            }

            $now = now();

            foreach ($beverageNeeds as $stockId => $neededQty) {
                $beverageStock->get($stockId)->decrement('quantity', $neededQty);
            }

            foreach ($quantityByMenuItem as $menuItemId => $neededQty) {
                $menuItem = $menuItems->get($menuItemId);

                if (! $menuItem || ! $menuItem->isStockTracked()) {
                    continue;
                }

                if ($menuItem->isRtcTracked()) {
                    $before = (float) $menuItem->rtcStock->servings;
                    $menuItem->rtcStock->decrement('servings', $neededQty);
                    // History for the Inventory Report: e.g. Menudo 35 → 25 for this order of 10
                    RtcServingMovement::record($menuItem, $lockedOrder, 'used', (int) $neededQty, $before);
                }

                $details->where('menu_item_id', $menuItemId)
                    ->each(fn ($detail) => $detail->update(['rtc_deducted_at' => $now]));
            }

            $lockedOrder->update(['order_status_id' => $newStatus->id]);

            return null;
        });
    }

    private function serializeOrder(Order $order): array
    {
        $canRevert = isset(self::REVERT_TRANSITIONS[$order->status_name])
            && ! $order->handed_off_at && $order->payment_status !== 'paid';

        $previousStatusLabels = ['Preparing' => 'Order Received', 'Ready' => 'Preparing'];

        return [
            'id'                    => $order->id,
            'order_number'          => $order->order_number,
            'customer_name'         => $order->customer?->full_name ?? 'Walk-in',
            // Walk-in orders: the food server who took the order (shown instead of the customer)
            'is_walk_in'            => $order->walkInOrder !== null,
            'served_by'             => $order->walkInOrder?->placedBy?->name,
            'order_type'            => $order->service_type,
            'order_type_label'      => $order->order_type_label,
            'table_number'          => $order->walkInOrder?->table_number,
            'status'                => $order->status_name,
            'status_label'          => $order->kitchen_status_label,
            'next_action'           => $order->next_kitchen_action,
            'created_at'            => $order->created_at?->toIso8601String(),
            'pickup_at'             => $order->pickup_at?->toIso8601String(),
            'party_size'            => $order->party_size,
            'item_count'            => $order->item_count,
            'estimated_completion'  => $order->estimated_completion?->toIso8601String(),
            'extra_prep_minutes'    => $order->extra_prep_minutes,
            'can_extend_prep'       => $order->canExtendPrepTime() && $order->extra_prep_minutes < self::MAX_EXTRA_PREP_MINUTES,
            'special_instructions'  => $order->special_instructions,
            'can_revert'            => $canRevert,
            'previous_status_label' => $previousStatusLabels[$order->status_name] ?? null,
            'items'                 => $order->details->map(fn ($d) => [
                'id'       => $d->id,
                'name'     => $d->item_name,
                'quantity' => $d->quantity,
                'notes'    => $d->notes,
                'done'     => $d->prepared_at !== null,
            ])->values(),
        ];
    }
}
