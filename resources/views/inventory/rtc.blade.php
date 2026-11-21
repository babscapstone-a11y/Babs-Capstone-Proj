@extends('layouts.admin')
@section('title', 'Raw Materials')

@section('styles')
<style>
.inv-page{padding:2rem;max-width:1400px;margin:0 auto}
.page-header{display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;margin-bottom:2rem;flex-wrap:wrap}
.page-title{font-size:1.5rem;font-weight:800;color:var(--dark);display:flex;align-items:center;gap:.65rem}
.page-title i{color:var(--primary)}
.page-sub{font-size:.83rem;color:var(--muted);margin-top:.25rem}
.stat-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:1.1rem;margin-bottom:2rem}
.stat-card{background:var(--surface);border-radius:14px;padding:1.1rem 1.25rem;border:1px solid var(--border);box-shadow:0 1px 3px rgba(0,0,0,.07)}
.stat-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1rem;margin-bottom:.75rem}
.stat-value{font-size:1.6rem;font-weight:800;color:var(--dark);line-height:1}
.stat-label{font-size:.75rem;font-weight:600;color:var(--muted);margin-top:.25rem;text-transform:uppercase;letter-spacing:.04em}
.stat-icon.blue{background:var(--blue-50);color:var(--blue-600)}.stat-icon.green{background:var(--green-50);color:var(--green-600)}.stat-icon.amber{background:var(--amber-50);color:var(--amber-600)}.stat-icon.red{background:var(--red-50);color:var(--red-600)}

.filter-bar{display:flex;align-items:center;gap:.6rem;flex-wrap:wrap;margin-bottom:1.25rem}
.search-wrap{position:relative;flex:1;min-width:220px}
.search-input{width:100%;padding:.55rem 2.3rem .55rem .85rem;border:1.5px solid var(--border);border-radius:10px;font-size:.84rem;font-family:inherit;color:var(--dark);outline:none;background:var(--surface)}
.search-input:focus{border-color:var(--primary)}
.search-clear{position:absolute;right:.6rem;top:50%;transform:translateY(-50%);border:none;background:transparent;color:var(--muted);cursor:pointer;padding:.25rem;display:none}
.search-wrap.has-value .search-clear{display:block}
.search-wrap.has-value .search-clear:hover{color:var(--primary)}
.results-count{font-size:.8rem;color:var(--muted);padding:.85rem 1.2rem 0}
#results.is-loading{opacity:.5;transition:opacity .15s}
.filter-select{padding:.55rem .9rem;border:1.5px solid var(--border);border-radius:10px;font-size:.83rem;font-family:inherit;color:var(--dark);outline:none;background:var(--surface);cursor:pointer}
.filter-select:focus{border-color:var(--primary)}
.btn{display:inline-flex;align-items:center;gap:.45rem;padding:.55rem 1.1rem;border-radius:10px;font-size:.83rem;font-weight:600;font-family:inherit;cursor:pointer;border:none;transition:all .18s;text-decoration:none}
.btn-primary{background:var(--primary);color:#fff}.btn-primary:hover{background:#B91C1C}
.btn-outline{background:var(--surface);border:1.5px solid var(--border);color:var(--dark)}.btn-outline:hover{border-color:var(--primary);color:var(--primary)}
.btn-sm{padding:.38rem .75rem;font-size:.78rem}

.card{background:var(--surface);border-radius:16px;border:1px solid var(--border);box-shadow:0 1px 3px rgba(0,0,0,.07);overflow:hidden}
.table-wrap{overflow-x:auto}
.inv-table{width:100%;border-collapse:collapse;font-size:.83rem}
.inv-table th{padding:.65rem 1rem;text-align:left;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);background:var(--surface-2);border-bottom:1px solid var(--border)}
.inv-table td{padding:.8rem 1rem;border-bottom:1px solid var(--line);color:var(--dark);vertical-align:middle}
.inv-table tr:last-child td{border-bottom:none}
.inv-table tr:hover td{background:var(--surface-2)}
.badge{display:inline-flex;align-items:center;gap:.3rem;padding:.22rem .65rem;border-radius:50px;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.04em;white-space:nowrap}
.badge-available{background:var(--green-100);color:var(--green-700)}.badge-low{background:var(--amber-100);color:var(--amber-700)}.badge-out{background:var(--red-100);color:var(--red-700)}
.progress-bar{height:6px;border-radius:3px;background:var(--surface-3);overflow:hidden;width:80px;margin-top:.3rem}
.progress-fill{height:100%;border-radius:3px;transition:width .3s}
.progress-green{background:#16A34A}.progress-amber{background:#F59E0B}.progress-red{background:#DC2626}
.empty-row td{text-align:center;color:var(--muted);padding:2rem;font-size:.84rem}
</style>
@endsection

@section('content')
<div class="inv-page">

    {{-- Header --}}
    <div class="page-header">
        <div>
            <div class="page-title"><i class="fas fa-drumstick-bite"></i> Raw Materials</div>
            <div class="page-sub">Track raw material stock levels and thresholds</div>
        </div>
        <div style="display:flex;gap:.6rem;flex-wrap:wrap">
            <a href="{{ route('inventory.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back</a>
            <button type="button" class="btn" style="background:#7C3AED;color:#fff" onclick="openAdjust()"><i class="fas fa-pen-to-square"></i> Adjust</button>
        </div>
    </div>

    @include('inventory.partials.tabs', ['active' => 'raw'])

    {{-- Stats --}}
    <div class="stat-grid">
        <div class="stat-card"><div class="stat-icon blue"><i class="fas fa-list"></i></div><div class="stat-value">{{ $totalRtc }}</div><div class="stat-label">Total Raw Materials</div></div>
        <div class="stat-card"><div class="stat-icon amber"><i class="fas fa-triangle-exclamation"></i></div><div class="stat-value">{{ $lowStock }}</div><div class="stat-label">Low Stock</div></div>
        <div class="stat-card"><div class="stat-icon red"><i class="fas fa-circle-xmark"></i></div><div class="stat-value">{{ $outOfStock }}</div><div class="stat-label">Out of Stock</div></div>
    </div>

    @if(session('success'))
    <div style="background:var(--green-50);border:1.5px solid var(--green-300);border-radius:12px;padding:.85rem 1.1rem;margin-bottom:1.5rem;display:flex;align-items:center;gap:.65rem;font-size:.85rem;color:var(--green-800);font-weight:500;"><i class="fas fa-check-circle" style="color:var(--green-600);"></i> {{ session('success') }}</div>
    @endif

    {{-- Filter --}}
    <form method="GET" action="{{ route('inventory.rtc') }}" class="filter-bar" id="liveFilterForm">
        <div class="search-wrap">
            <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Search item, category…" class="search-input" autocomplete="off">
            <button type="button" class="search-clear" aria-label="Clear search"><i class="fas fa-times"></i></button>
        </div>
        <select name="status" class="filter-select">
            <option value="">All Status</option>
            <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Available</option>
            <option value="low_stock" {{ request('status') === 'low_stock' ? 'selected' : '' }}>Low Stock</option>
            <option value="out_of_stock" {{ request('status') === 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
        </select>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Filter</button>
        @if(request()->hasAny(['search','status']))
        <a href="{{ route('inventory.rtc') }}" class="btn btn-outline btn-sm"><i class="fas fa-times"></i> Clear</a>
        @endif
    </form>

    {{-- Table --}}
    <div class="card" id="results">
        @include('inventory._rtc-results', ['items' => $items])
    </div>

</div>

@include('inventory.partials.adjust-modal', [
    'field' => 'inventory_item_id', 'itemLabel' => 'Raw Material Item', 'options' => $adjustOptions,
    'decimals' => 2, 'searchHint' => 'Search raw material items…',
])
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    LiveTable.init({
        formSelector: '#liveFilterForm',
        resultsSelector: '#results',
        url: '{{ route('inventory.rtc') }}',
        searchFieldName: 'search',
        debounceMs: 300,
    });
});
</script>
@endsection
