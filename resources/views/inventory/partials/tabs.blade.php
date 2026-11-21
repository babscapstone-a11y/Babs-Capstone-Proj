{{--
    Stock Inventory tabs (same look as the Reports tabs). Shown on the overview and on each
    page a tab opens, with the current one underlined. $active: overview | raw | rtc |
    beverages (none on the Repurchase List pages). Low Stock / Out of Stock are panels on
    the overview instead of tabs.
--}}
@php
    $active = $active ?? null;
    $tabs = [
        'overview'     => ['Overview',       'fa-boxes-stacked',      route('inventory.index'), null],
        'raw'          => ['Raw Materials',     'fa-drumstick-bite',     route('inventory.rtc'), \App\Models\InventoryItem::rtc()->count()],
        'rtc'          => ['RTC Items',      'fa-utensils',           route('inventory.rtc-inventory'), \App\Models\MenuItem::rtcTracked()->count()],
        'beverages'    => ['Beverage Items', 'fa-bottle-water',       route('inventory.beverages'), \App\Models\InventoryItem::beverage()->count()],
    ];
@endphp
<style>
    .inv-tabs { display: flex; gap: .25rem; margin-bottom: 1.5rem; border-bottom: 1.5px solid var(--border); overflow-x: auto; overflow-y: hidden; }
    .inv-tab {
        display: inline-flex; align-items: center; gap: .5rem; padding: .7rem 1.1rem;
        border-bottom: 2.5px solid transparent; border-radius: 10px 10px 0 0; white-space: nowrap;
        font-size: .9rem; font-weight: 600; color: var(--muted); text-decoration: none; transition: color .15s, background .15s;
    }
    .inv-tab i { font-size: .9rem; }
    .inv-tab:hover { color: var(--dark); background: rgba(var(--ink-rgb),0.04); }
    .inv-tab.active { color: var(--primary); border-bottom-color: var(--primary); font-weight: 700; }
    .inv-tab-count {
        font-size: .72rem; font-weight: 700; min-width: 1.5rem; padding: .08rem .45rem; border-radius: 50px; text-align: center;
        background: rgba(var(--ink-rgb),0.07); color: var(--muted);
    }
    .inv-tab.active .inv-tab-count { background: var(--primary); color: #fff; }
</style>
<nav class="inv-tabs no-print" aria-label="Stock inventory">
    @foreach($tabs as $key => [$label, $icon, $url, $count])
        <a href="{{ $url }}" class="inv-tab {{ $active === $key ? 'active' : '' }}" @if($active === $key) aria-current="page" @endif>
            <i class="fas {{ $icon }}"></i> {{ $label }}
            @if($count !== null)
                <span class="inv-tab-count">{{ $count }}</span>
            @endif
        </a>
    @endforeach
</nav>
