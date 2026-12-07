@extends('layouts.customer')

@section('title', "Bab's Resto – Digital Menu")

@section('styles')
<style>
/* ══════════════════════════════════════════════
   TOP NAV
══════════════════════════════════════════════ */
.top-nav {
    position: sticky; top: 0; z-index: 900;
    background: var(--white);
    border-bottom: 1px solid var(--border);
    box-shadow: var(--shadow-sm);
}
.nav-inner {
    max-width: 1280px; margin: 0 auto;
    display: flex; align-items: center; gap: 1rem;
    padding: .75rem 1.5rem;
}
.nav-logo {
    display: flex; align-items: center; gap: .6rem; flex-shrink: 0;
}
.nav-logo-icon {
    width: 40px; height: 40px; border-radius: 10px;
    background: linear-gradient(135deg, var(--primary), var(--primary-dk));
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem; color: #fff;
}
.nav-logo-text { font-weight: 800; font-size: 1.05rem; color: var(--dark); }
.nav-logo-sub  { font-size: .68rem; font-weight: 500; color: var(--muted); letter-spacing: .04em; margin-top: -3px; }

.nav-search {
    flex: 1; min-width: 0; max-width: 480px;
    display: flex; align-items: center;
    background: var(--bg); border: 1.5px solid var(--border);
    border-radius: 50px; overflow: hidden;
    transition: border-color .2s;
}
.nav-search:focus-within { border-color: var(--primary); }
.nav-search i { padding: 0 .8rem 0 1.1rem; color: var(--muted); font-size: .9rem; }
.nav-search input {
    flex: 1; border: none; background: transparent;
    font-family: inherit; font-size: .88rem; color: var(--text);
    padding: .6rem 0; outline: none;
}
.nav-search input::placeholder { color: var(--muted); }
.nav-search-btn {
    padding: .5rem 1.1rem; background: var(--primary); border: none;
    color: #fff; font-size: .82rem; font-weight: 600; font-family: inherit;
    cursor: pointer; transition: background .2s;
    border-radius: 0 50px 50px 0;
}
.nav-search-btn:hover { background: var(--primary-dk); }

.nav-actions { display: flex; align-items: center; gap: .75rem; margin-left: auto; }

.cart-btn {
    position: relative; display: flex; align-items: center; justify-content: center;
    width: 44px; height: 44px; border-radius: 50%;
    background: var(--bg); border: 1.5px solid var(--border);
    cursor: pointer; transition: all .2s; color: var(--dark);
    font-size: 1.1rem;
}
.cart-btn:hover { background: #fee2e2; border-color: var(--primary); color: var(--primary); }
.cart-badge {
    position: absolute; top: -4px; right: -4px;
    width: 20px; height: 20px; border-radius: 50%;
    background: var(--primary); color: #fff;
    font-size: .65rem; font-weight: 700;
    display: flex; align-items: center; justify-content: center;
    border: 2px solid var(--white);
    transition: transform .2s;
}
.cart-badge.bump { animation: cartBump .3s cubic-bezier(.36,.07,.19,.97); }
@keyframes cartBump { 0%,100%{transform:scale(1)} 50%{transform:scale(1.55)} }

.profile-menu { position: relative; }
.profile-btn {
    display: flex; align-items: center; gap: .5rem;
    padding: .4rem .8rem .4rem .5rem;
    border-radius: 50px; border: 1.5px solid var(--border);
    background: var(--bg); cursor: pointer;
    transition: all .2s; font-family: inherit;
}
.profile-btn:hover { border-color: var(--primary); background: #fff; }
.profile-avatar {
    width: 32px; height: 32px; border-radius: 50%;
    background: linear-gradient(135deg, var(--primary), var(--accent));
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: .78rem; font-weight: 700;
    overflow: hidden; flex-shrink: 0;
}
.profile-avatar img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; }
.profile-name { font-size: .82rem; font-weight: 600; color: var(--dark); max-width: 100px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.profile-dropdown {
    display: none; position: absolute; right: 0; top: calc(100% + 8px);
    background: var(--white); border: 1px solid var(--border);
    border-radius: 14px; box-shadow: var(--shadow-lg);
    min-width: 200px; overflow: hidden; z-index: 1000;
}
.profile-dropdown.open { display: block; animation: dropDown .2s ease; }
@keyframes dropDown { from { opacity:0; transform:translateY(-8px) } to { opacity:1; transform:translateY(0) } }
.dropdown-header { padding: .8rem 1rem; border-bottom: 1px solid var(--border); }
.dropdown-header-name { font-weight: 700; font-size: .88rem; color: var(--dark); }
.dropdown-header-email { font-size: .76rem; color: var(--muted); }
.dropdown-item {
    display: flex; align-items: center; gap: .6rem;
    padding: .7rem 1rem; font-size: .84rem; color: var(--text);
    transition: background .15s; cursor: pointer; width: 100%; border: none;
    background: none; font-family: inherit; text-align: left;
}
.dropdown-item:hover { background: var(--bg); }
.dropdown-item.danger { color: var(--primary); }
.dropdown-item i { width: 16px; text-align: center; color: var(--muted); }
.dropdown-item.danger i { color: var(--primary); }

/* ── Top nav responsive (phones) ── */
@media (max-width: 768px) {
    .nav-inner { gap: .6rem; padding: .65rem 1rem; }
    .nav-logo-sub { display: none; }
    .nav-search-btn { display: none; }
    .nav-search input { font-size: .82rem; }
}
@media (max-width: 480px) {
    .nav-logo-text { display: none; }
    .profile-name { display: none; }
    .nav-search i { padding: 0 .5rem 0 .7rem; }
    .nav-search input { font-size: .8rem; }
}

/* ══════════════════════════════════════════════
   HERO SECTION
══════════════════════════════════════════════ */
.hero {
    background: linear-gradient(135deg, #1a0a0a 0%, #3b0f0f 35%, #7f1d1d 70%, #dc2626 100%);
    color: #fff; padding: 3.5rem 1.5rem;
    position: relative; overflow: hidden;
}
.hero::before {
    content: ''; position: absolute; inset: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Ccircle cx='30' cy='30' r='28'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    pointer-events: none;
}
.hero-inner {
    max-width: 1280px; margin: 0 auto;
    display: flex; align-items: center; justify-content: space-between;
    gap: 2rem; position: relative;
}
.hero-text { max-width: 540px; }
.hero-tag {
    display: inline-flex; align-items: center; gap: .5rem;
    background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.2);
    border-radius: 50px; padding: .3rem .85rem;
    font-size: .78rem; font-weight: 600; letter-spacing: .04em;
    margin-bottom: 1.2rem; text-transform: uppercase;
}
.hero-tag i { color: var(--accent); }
.hero-title { font-size: clamp(1.8rem, 4vw, 2.8rem); font-weight: 900; line-height: 1.15; margin-bottom: .8rem; }
.hero-title span { color: var(--accent); }
.hero-sub { font-size: .95rem; font-weight: 400; opacity: .8; line-height: 1.7; max-width: 400px; }
.hero-icons {
    display: flex; flex-direction: column; gap: 1rem;
    opacity: .15; font-size: 5rem; color: var(--accent);
    flex-shrink: 0;
}

@media (max-width: 700px) {
    .hero { padding: 2.25rem 1.25rem; }
    .hero-inner { flex-direction: column; align-items: flex-start; gap: 1.25rem; }
    .hero-icons { display: none; }
}

/* ══════════════════════════════════════════════
   MAIN CONTENT AREA
══════════════════════════════════════════════ */
.catalog-layout {
    max-width: 1280px; margin: 0 auto;
    padding: 1.75rem 1.5rem 2rem;
}

/* ── Category tabs (top, all screen sizes) — stick under the nav bar while scrolling ── */
.cat-tabs-bar {
    position: sticky; top: var(--nav-h, 72px); z-index: 800;
    background: var(--bg);
    border-bottom: 1px solid var(--border);
}
.cat-chips-row {
    max-width: 1280px; margin: 0 auto;
    display: flex; gap: .5rem; overflow-x: auto; padding: .9rem 1.5rem;
    scrollbar-width: none; -ms-overflow-style: none;
}
.cat-chips-row::-webkit-scrollbar { display: none; }
.cat-chip {
    flex-shrink: 0; display: inline-flex; align-items: center; gap: .45rem;
    padding: .45rem 1rem; border-radius: 50px;
    border: 1.5px solid var(--border); background: var(--white);
    font-size: .82rem; font-weight: 600; color: var(--text);
    cursor: pointer; transition: all .2s; white-space: nowrap;
}
.cat-chip:hover { border-color: var(--primary); color: var(--primary); }
.cat-chip.active { background: var(--primary); border-color: var(--primary); color: #fff; }
.cat-chip-count {
    background: var(--bg); color: var(--muted);
    font-size: .7rem; font-weight: 700; padding: .05rem .45rem;
    border-radius: 50px; min-width: 20px; text-align: center;
}
.cat-chip.active .cat-chip-count { background: rgba(255,255,255,.22); color: #fff; }

/* ── Main feed ── */
.menu-feed { min-width: 0; }
.section-block { margin-bottom: 3rem; scroll-margin-top: calc(var(--nav-h, 72px) + var(--tabs-h, 70px) + 12px); }
.section-heading {
    display: flex; align-items: center; gap: .75rem;
    margin-bottom: 1.25rem; padding-bottom: .75rem;
    border-bottom: 2px solid var(--border);
}
.section-heading h2 { font-size: 1.1rem; font-weight: 800; color: var(--dark); }
.section-heading-count {
    background: var(--bg); color: var(--muted);
    font-size: .75rem; font-weight: 700; padding: .2rem .6rem;
    border-radius: 50px;
}
.section-icon { font-size: 1.2rem; color: var(--primary); }

/* ── Menu Grid ── */
.menu-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
    gap: 1.25rem;
}
@media (max-width: 640px) { .menu-grid { grid-template-columns: repeat(2, 1fr); gap: .75rem; } }
@media (max-width: 380px) { .menu-grid { grid-template-columns: 1fr; } }

.menu-card {
    background: var(--white); border-radius: var(--radius);
    border: 1px solid var(--border); overflow: hidden;
    cursor: pointer; transition: transform .22s ease, box-shadow .22s ease;
    box-shadow: var(--shadow-sm);
    animation: cardFadeIn .4s ease both;
}
.menu-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-md); }
@keyframes cardFadeIn { from { opacity:0; transform:translateY(12px) } to { opacity:1; transform:translateY(0) } }

.card-img {
    width: 100%; aspect-ratio: 4/3; overflow: hidden;
    background: var(--bg); position: relative;
}
.card-img img {
    width: 100%; height: 100%; object-fit: cover;
    transition: transform .35s ease;
}
.menu-card:hover .card-img img { transform: scale(1.06); }
.card-img-placeholder {
    width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;
    font-size: 2.5rem; color: #d1d5db;
    background: linear-gradient(135deg, #f9fafb, #f3f4f6);
}
.card-type-badge {
    position: absolute; top: 8px; left: 8px;
    padding: .22rem .6rem; border-radius: 50px;
    font-size: .68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em;
    backdrop-filter: blur(8px);
}
.badge-food     { background: rgba(34,197,94,.85); color: #fff; }
.badge-beverage { background: rgba(59,130,246,.85); color: #fff; }
.card-stock-badge {
    position: absolute; top: 8px; right: 8px;
    padding: .22rem .6rem; border-radius: 50px;
    font-size: .68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em;
    backdrop-filter: blur(8px);
}
.stock-low { background: rgba(245,158,11,.9); color: #fff; }

/* Sold-out cards are faded and can't be opened, like on the Food Server screen.
   The fade goes on the card's contents because the card's fade-in animation
   keeps its own opacity at 1. */
.menu-card-disabled { cursor: default; }
.menu-card-disabled .card-img,
.menu-card-disabled .card-body { opacity: .68; }
.menu-card-disabled:hover { transform: none; box-shadow: var(--shadow-sm); }
.menu-card-disabled:hover .card-img img { transform: none; }
.card-unavailable-overlay {
    position: absolute; inset: 0; background: rgba(17,24,39,0.55);
    display: flex; align-items: center; justify-content: center; padding: .5rem;
}
.badge { display: inline-flex; align-items: center; gap: .3rem; border-radius: 50px; font-size: .68rem; font-weight: 700; padding: .22rem .6rem; white-space: nowrap; }
.badge-avail-no { background: rgba(255,255,255,0.92); color: #4B5563; }

.card-body { padding: .85rem; }
.card-category { font-size: .71rem; font-weight: 600; color: var(--primary); text-transform: uppercase; letter-spacing: .05em; margin-bottom: .2rem; }
.card-name { font-size: .9rem; font-weight: 700; color: var(--dark); line-height: 1.3; margin-bottom: .3rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.card-desc { font-size: .75rem; color: var(--muted); line-height: 1.5; margin-bottom: .75rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.card-footer { display: flex; align-items: center; justify-content: space-between; }
.card-price { font-size: 1rem; font-weight: 800; color: var(--primary); }

.add-btn {
    width: 34px; height: 34px; border-radius: 50%;
    background: var(--primary); border: none; color: #fff;
    font-size: .95rem; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: background .2s, transform .15s;
}
.add-btn:hover { background: var(--primary-dk); transform: scale(1.1); }
.add-btn:active { transform: scale(.95); }
.add-btn:disabled {
    background: #d1d5db; cursor: not-allowed;
    transform: none !important;
}

/* ── Empty state ── */
.empty-state {
    text-align: center; padding: 4rem 2rem; color: var(--muted);
    background: var(--white); border-radius: var(--radius);
    border: 1px solid var(--border);
}
.empty-icon { font-size: 3rem; margin-bottom: 1rem; opacity: .4; }
.empty-title { font-size: 1.1rem; font-weight: 700; color: var(--dark); margin-bottom: .4rem; }

/* ══════════════════════════════════════════════
   ITEM DETAIL MODAL
══════════════════════════════════════════════ */
.modal-overlay {
    position: fixed; inset: 0; z-index: 1000;
    background: rgba(0,0,0,.6); backdrop-filter: blur(4px);
    display: none; align-items: center; justify-content: center; padding: 1rem;
}
.modal-overlay.open { display: flex; animation: overlayIn .25s ease; }
@keyframes overlayIn { from { opacity:0 } to { opacity:1 } }

.item-modal {
    background: var(--white); border-radius: 20px;
    width: 100%; max-width: 640px;
    max-height: 90vh; overflow-y: auto;
    box-shadow: var(--shadow-lg);
    animation: modalSlide .3s cubic-bezier(.34,1.56,.64,1) both;
}
@keyframes modalSlide { from { opacity:0; transform:scale(.88) translateY(24px) } to { opacity:1; transform:scale(1) translateY(0) } }

.modal-img {
    width: 100%; aspect-ratio: 16/9; background: var(--bg); overflow: hidden;
    border-radius: 20px 20px 0 0; position: relative;
}
.modal-img img { width:100%; height:100%; object-fit:cover; }
.modal-img-placeholder {
    width:100%;height:100%;display:flex;align-items:center;justify-content:center;
    font-size:4rem;color:#d1d5db;
    background:linear-gradient(135deg,#f9fafb,#f3f4f6);
}
.modal-close-btn {
    position: absolute; top: 12px; right: 12px;
    width: 36px; height: 36px; border-radius: 50%;
    background: rgba(0,0,0,.5); border: none; color: #fff;
    font-size: .9rem; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: background .2s;
}
.modal-close-btn:hover { background: rgba(0,0,0,.75); }

.modal-body { padding: 1.5rem; }
.modal-badges { display: flex; gap: .5rem; margin-bottom: .75rem; flex-wrap: wrap; }
.modal-badge {
    padding: .25rem .7rem; border-radius: 50px;
    font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em;
}
.modal-badge-cat  { background: #fee2e2; color: var(--primary); }
.modal-badge-food { background: #dcfce7; color: #16a34a; }
.modal-badge-bev  { background: #dbeafe; color: #1d4ed8; }

.modal-name { font-size: 1.4rem; font-weight: 800; color: var(--dark); margin-bottom: .5rem; }
.modal-desc { font-size: .88rem; color: var(--muted); line-height: 1.7; margin-bottom: 1.25rem; }
.modal-price { font-size: 1.6rem; font-weight: 900; color: var(--primary); margin-bottom: 1.5rem; }

.modal-qty-row {
    display: flex; align-items: center; justify-content: space-between;
    background: var(--bg); border-radius: 14px; padding: 1rem 1.25rem;
    margin-bottom: 1rem;
}
.modal-qty-label { font-size: .88rem; font-weight: 600; color: var(--dark); }
.qty-control { display: flex; align-items: center; gap: .75rem; }
.qty-btn {
    width: 36px; height: 36px; border-radius: 50%;
    border: 2px solid var(--border); background: var(--white);
    font-size: 1rem; font-weight: 700; cursor: pointer; color: var(--dark);
    display: flex; align-items: center; justify-content: center;
    transition: all .18s;
}
.qty-btn:hover { border-color: var(--primary); color: var(--primary); background: #fee2e2; }
.qty-btn:disabled { opacity: .35; cursor: not-allowed; }
.qty-value { font-size: 1.1rem; font-weight: 800; min-width: 28px; text-align: center; color: var(--dark); }

.modal-add-btn {
    width: 100%; padding: 1rem; border-radius: 14px;
    background: var(--primary); border: none; color: #fff;
    font-size: 1rem; font-weight: 700; font-family: inherit;
    cursor: pointer; transition: background .2s, transform .15s;
    display: flex; align-items: center; justify-content: center; gap: .65rem;
}
.modal-add-btn:hover { background: var(--primary-dk); }
.modal-add-btn:active { transform: scale(.98); }
.modal-add-btn i { font-size: 1rem; }
.modal-add-btn:disabled {
    background: #d1d5db; cursor: not-allowed; transform: none !important;
}
.modal-stock-note {
    font-size: .8rem; font-weight: 600; margin-bottom: 1rem;
    padding: .6rem .9rem; border-radius: 10px;
}
.modal-stock-note.low { background: #fef3c7; color: #92400e; }
.modal-stock-note.out { background: #f3f4f6; color: #4b5563; }

/* ── Floating cart FAB (mobile) ── */
.cart-fab {
    display: none;
    position: fixed; bottom: 1.5rem; right: 1.5rem; z-index: 800;
    background: var(--primary); color: #fff;
    border: none; border-radius: 50px; padding: .8rem 1.4rem;
    font-size: .88rem; font-weight: 700; font-family: inherit;
    cursor: pointer; box-shadow: 0 8px 28px rgba(220,38,38,.45);
    align-items: center; gap: .6rem;
    transition: transform .2s;
}
.cart-fab:hover { transform: scale(1.04); }
.cart-fab-count {
    background: #fff; color: var(--primary);
    font-size: .75rem; font-weight: 800;
    width: 22px; height: 22px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
}
@media (max-width: 900px) { .cart-fab { display: flex; } }

/* ── Skeleton loading ── */
.skeleton {
    background: linear-gradient(90deg, #f3f4f6 25%, #e9eaec 50%, #f3f4f6 75%);
    background-size: 200% 100%;
    animation: shimmer 1.6s infinite linear;
    border-radius: 8px;
}
@keyframes shimmer { 0% { background-position:200% 0 } 100% { background-position:-200% 0 } }
</style>
@endsection

@section('content')

{{-- ══ TOP NAVIGATION ══ --}}
<nav class="top-nav">
    <div class="nav-inner">
        {{-- Logo --}}
        <a href="{{ route('catalog.index') }}" class="nav-logo">
            <div class="nav-logo-icon"><i class="fas fa-utensils"></i></div>
            <div>
                <div class="nav-logo-text">BAB'S RESTO</div>
                <div class="nav-logo-sub">Online Menu</div>
            </div>
        </a>

        {{-- Search --}}
        {{-- Filters the menu as you type; the button just applies the same filter --}}
        <form class="nav-search" role="search" onsubmit="event.preventDefault(); window.applyCatalogSearch && applyCatalogSearch();">
            <i class="fas fa-search"></i>
            <input type="search" id="catalogSearchInput" value="{{ request('q') }}" placeholder="Search food, drinks, categories…" autocomplete="off" aria-label="Search the menu">
            <button type="submit" class="nav-search-btn">Search</button>
        </form>

        {{-- Actions --}}
        <div class="nav-actions">
            <a href="{{ route('cart.index') }}" class="cart-btn" aria-label="View cart" title="View Cart">
                <i class="fas fa-shopping-cart"></i>
                <span class="cart-badge" id="cartBadge">{{ $cartCount }}</span>
            </a>

            {{-- Profile dropdown --}}
            <div class="profile-menu">
                @php $navCustomer = auth('customer')->user(); @endphp
                <button class="profile-btn" id="profileBtn" aria-expanded="false">
                    {{-- Profile picture when there is one, otherwise the initials (same as the other customer pages) --}}
                    <div class="profile-avatar">
                        @if($navCustomer->profile_picture_url)
                            <img src="{{ $navCustomer->profile_picture_url }}" alt="">
                        @else
                            {{ $navCustomer->initials }}
                        @endif
                    </div>
                    <span class="profile-name">{{ $navCustomer->first_name }}</span>
                    <i class="fas fa-chevron-down" style="font-size:.7rem;color:var(--muted);"></i>
                </button>
                <div class="profile-dropdown" id="profileDropdown">
                    <div class="dropdown-header">
                        <div class="dropdown-header-name">{{ $navCustomer->full_name }}</div>
                        <div class="dropdown-header-email">{{ $navCustomer->email }}</div>
                    </div>
                    <a href="{{ route('account.index') }}" class="dropdown-item">
                        <i class="fas fa-user"></i> My Profile
                    </a>
                    <a href="{{ route('account.index', ['tab' => 'orders']) }}" class="dropdown-item">
                        <i class="fas fa-receipt"></i> Order History
                    </a>
                    <div style="height:1px;background:var(--border)"></div>
                    <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                        @csrf
                    </form>
                    <button type="button" class="dropdown-item danger" onclick="openConfirmModal({
                            title: 'Log Out?',
                            desc: 'Are you sure you want to log out of your account?',
                            confirmText: 'Log Out',
                            onConfirm: () => document.getElementById('logoutForm').submit(),
                        })">
                        <i class="fas fa-sign-out-alt"></i> Log Out
                    </button>
                </div>
            </div>
        </div>
    </div>
</nav>

{{-- ══ HERO SECTION ══ --}}
<section class="hero">
    <div class="hero-inner">
        <div class="hero-text">
            <div class="hero-tag">
                <i class="fas fa-circle" style="font-size:.5rem;color:#4ade80;"></i>
                Now Serving
            </div>
            <h1 class="hero-title">
                Authentic <span>Filipino</span><br>Flavors, Delivered
            </h1>
            <p class="hero-sub">
                Browse our full menu, add your favorites to the cart, and enjoy a seamless ordering experience right from your table.
            </p>
        </div>
        <div class="hero-icons" aria-hidden="true">
            <i class="fas fa-bowl-food"></i>
        </div>
    </div>
</section>

{{-- ── Category tabs ── --}}
<div class="cat-tabs-bar">
    <nav class="cat-chips-row" id="catChips" aria-label="Menu categories">
        <a href="{{ route('catalog.index') }}"
           data-cat="all" class="cat-chip {{ !request('category') ? 'active' : '' }}"
           @if(!request('category')) aria-current="page" @endif>
            <i class="fas fa-th-large" style="font-size:.75rem;opacity:.75"></i> All Items
            <span class="cat-chip-count">{{ $menuItems->count() }}</span>
        </a>
        @foreach($categories as $cat)
            @if($cat->menu_items_count > 0)
            <a href="{{ route('catalog.index', ['category' => $cat->id]) }}"
               data-cat="{{ $cat->id }}" class="cat-chip {{ request('category') == $cat->id ? 'active' : '' }}"
               @if(request('category') == $cat->id) aria-current="page" @endif>
                {{ $cat->category_name }}
                <span class="cat-chip-count">{{ $cat->menu_items_count }}</span>
            </a>
            @endif
        @endforeach
    </nav>
</div>

{{-- ══ MAIN CATALOG LAYOUT ══ --}}
<div class="catalog-layout">

    {{-- ── Menu Feed ── --}}
    <main class="menu-feed">

        {{-- Live search summary (filled in by script while something is typed) --}}
        <div id="searchSummary" style="display:none;margin-bottom:1.25rem;align-items:center;gap:.6rem;flex-wrap:wrap;">
            <span style="font-size:.88rem;color:var(--muted);">
                <i class="fas fa-search"></i>
                Showing results for "<strong id="searchSummaryTerm" style="color:var(--dark);"></strong>"
                &mdash; <span id="searchSummaryCount"></span>
            </span>
            <button type="button" id="searchClearBtn" style="background:none;border:none;cursor:pointer;font-family:inherit;font-size:.8rem;color:var(--primary);font-weight:600;">
                <i class="fas fa-times-circle"></i> Clear
            </button>
        </div>

        <div class="empty-state" id="searchNoMatches" style="display:none">
            <div class="empty-icon"><i class="fas fa-search"></i></div>
            <div class="empty-title">No items found</div>
            <p style="font-size:.85rem;max-width:320px;margin:.5rem auto 0;">
                No menu items match "<span id="searchNoMatchesTerm"></span>". Try a different keyword.
            </p>
        </div>

        @if($menuItems->isEmpty())
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-search"></i></div>
            <div class="empty-title">No items found</div>
            <p style="font-size:.85rem;max-width:320px;margin:.5rem auto 1.25rem;">
                No menu items are currently available. Please check back soon.
            </p>
            @if(request('category'))
            <a href="{{ route('catalog.index') }}" style="display:inline-flex;align-items:center;gap:.5rem;padding:.6rem 1.2rem;border-radius:50px;background:var(--primary);color:#fff;font-size:.85rem;font-weight:600;">
                <i class="fas fa-arrow-left"></i> Browse All
            </a>
            @endif
        </div>

        @elseif(request('category'))
        {{-- Single category view --}}
        @php $cat = $categories->firstWhere('id', request('category')); @endphp
        <div class="section-block">
            <div class="section-heading">
                <i class="section-icon fas fa-utensils"></i>
                <h2>{{ $cat?->category_name ?? 'Items' }}</h2>
                <span class="section-heading-count">{{ $menuItems->count() }}</span>
            </div>
            <div class="menu-grid">
                @foreach($menuItems as $item)
                    @include('customer._menu_card', ['item' => $item])
                @endforeach
            </div>
        </div>

        @else
        {{-- All categories grouped --}}
        @foreach($categories as $cat)
            @php $items = $itemsByCategory->get($cat->id, collect()); @endphp
            @if($items->isNotEmpty())
            <div class="section-block" id="cat-{{ $cat->id }}">
                <div class="section-heading">
                    <i class="section-icon fas fa-utensils"></i>
                    <h2>{{ $cat->category_name }}</h2>
                    <span class="section-heading-count">{{ $items->count() }}</span>
                </div>
                <div class="menu-grid">
                    @foreach($items as $item)
                        @include('customer._menu_card', ['item' => $item])
                    @endforeach
                </div>
            </div>
            @endif
        @endforeach

        {{-- Items with no category --}}
        @php $uncategorized = $itemsByCategory->get(null, collect()); @endphp
        @if($uncategorized->isNotEmpty())
        <div class="section-block">
            <div class="section-heading">
                <i class="section-icon fas fa-ellipsis-h"></i>
                <h2>Others</h2>
                <span class="section-heading-count">{{ $uncategorized->count() }}</span>
            </div>
            <div class="menu-grid">
                @foreach($uncategorized as $item)
                    @include('customer._menu_card', ['item' => $item])
                @endforeach
            </div>
        </div>
        @endif
        @endif

    </main>
</div>

{{-- ══ ITEM DETAIL MODAL ══ --}}
<div class="modal-overlay" id="itemModal" role="dialog" aria-modal="true" aria-labelledby="modalName">
    <div class="item-modal">
        <div class="modal-img" id="modalImgWrapper">
            <div class="modal-img-placeholder" id="modalImgPlaceholder"><i class="fas fa-utensils"></i></div>
            <img id="modalImg" src="" alt="" style="display:none;">
            <button class="modal-close-btn" id="modalCloseBtn" aria-label="Close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <div class="modal-badges">
                <span class="modal-badge modal-badge-cat" id="modalCategory">Category</span>
                <span class="modal-badge" id="modalTypeBadge">Food</span>
            </div>
            <h2 class="modal-name" id="modalName">Item Name</h2>
            <p class="modal-desc" id="itemModalDesc"></p>
            <div class="modal-price" id="modalPrice">₱0.00</div>

            <div class="modal-stock-note" id="modalStockNote" style="display:none"></div>

            <div class="modal-qty-row" id="modalQtyRow">
                <span class="modal-qty-label">Quantity</span>
                <div class="qty-control">
                    <button class="qty-btn" id="qtyDec" aria-label="Decrease">−</button>
                    <span class="qty-value" id="qtyVal">1</span>
                    <button class="qty-btn" id="qtyInc" aria-label="Increase">+</button>
                </div>
            </div>

            <button class="modal-add-btn" id="addToCartBtn">
                <i class="fas fa-cart-plus"></i>
                <span id="addToCartBtnText">Add to Cart — ₱0.00</span>
            </button>
        </div>
    </div>
</div>

{{-- ══ FLOATING CART FAB ══ --}}
<a href="{{ route('cart.index') }}" class="cart-fab" aria-label="View cart">
    <i class="fas fa-shopping-cart"></i>
    <span>Cart</span>
    <span class="cart-fab-count" id="cartFabCount">{{ $cartCount }}</span>
</a>

@endsection

@section('scripts')
<script>
/* Real-time search: as the customer types, only cards whose name, description or category
   contain the text stay visible. Empty sections and their category tabs are hidden, and the
   counts on headings and tabs show how many items match. Nothing reloads. */
(function () {
    const input = document.getElementById('catalogSearchInput');
    const sections = Array.from(document.querySelectorAll('.menu-feed .section-block'));
    const chips = Array.from(document.querySelectorAll('#catChips .cat-chip'));
    const summary = document.getElementById('searchSummary');
    const noMatches = document.getElementById('searchNoMatches');

    // Remember each heading's/tab's full count so it can be put back when the search is cleared
    sections.forEach(s => { const c = s.querySelector('.section-heading-count'); if (c) c.dataset.total = c.textContent; });
    chips.forEach(c => { const n = c.querySelector('.cat-chip-count'); if (n) n.dataset.total = n.textContent; });

    window.applyCatalogSearch = function () {
        const raw = input.value.trim();
        const term = raw.toLowerCase();
        let total = 0;

        sections.forEach(section => {
            let matches = 0;
            section.querySelectorAll('.menu-card').forEach(card => {
                const hit = !term || card.dataset.search.includes(term);
                card.style.display = hit ? '' : 'none';
                if (hit) matches++;
            });
            section.style.display = matches ? '' : 'none';
            const count = section.querySelector('.section-heading-count');
            if (count) count.textContent = term ? matches : count.dataset.total;
            total += matches;

            // Matching category tab: same count, hidden when nothing in it matches
            const chip = section.id ? chips.find(c => 'cat-' + c.dataset.cat === section.id) : null;
            if (chip) {
                chip.style.display = matches ? '' : 'none';
                const n = chip.querySelector('.cat-chip-count');
                if (n) n.textContent = term ? matches : n.dataset.total;
            }
        });

        const allCount = chips.find(c => c.dataset.cat === 'all')?.querySelector('.cat-chip-count');
        if (allCount) allCount.textContent = term ? total : allCount.dataset.total;

        if (sections.length) {
            summary.style.display = term && total ? 'flex' : 'none';
            noMatches.style.display = term && !total ? '' : 'none';
            document.getElementById('searchSummaryTerm').textContent = raw;
            document.getElementById('searchSummaryCount').textContent = total + (total === 1 ? ' item found' : ' items found');
            document.getElementById('searchNoMatchesTerm').textContent = raw;
        }

        window.dispatchEvent(new Event('scroll'));   // let the tab highlight catch up
    };

    input.addEventListener('input', applyCatalogSearch);
    document.getElementById('searchClearBtn').addEventListener('click', () => {
        input.value = '';
        applyCatalogSearch();
        input.focus();
    });
    applyCatalogSearch();
})();

/* Category tabs: stick under the nav bar; on "All Items" they jump to sections and follow the scroll */
(function () {
    const root    = document.documentElement;
    const nav     = document.querySelector('.top-nav');
    const tabsBar = document.querySelector('.cat-tabs-bar');
    const row     = document.getElementById('catChips');
    const chips   = Array.from(row.querySelectorAll('.cat-chip'));

    const measure = () => {
        if (nav) root.style.setProperty('--nav-h', nav.offsetHeight + 'px');
        if (tabsBar) root.style.setProperty('--tabs-h', tabsBar.offsetHeight + 'px');
    };
    measure();
    window.addEventListener('resize', measure);

    // Scroll only the tab row sideways (never the page) so the highlighted tab is visible
    function revealChip(chip, smooth) {
        const left = chip.offsetLeft - (row.clientWidth - chip.offsetWidth) / 2;
        row.scrollTo({ left: Math.max(0, left), behavior: smooth ? 'smooth' : 'auto' });
    }

    function highlight(cat) {
        chips.forEach(c => {
            const on = c.dataset.cat === cat;
            c.classList.toggle('active', on);
            on ? c.setAttribute('aria-current', 'true') : c.removeAttribute('aria-current');
            if (on) revealChip(c, true);
        });
    }

    const active = row.querySelector('.cat-chip.active');
    if (active) revealChip(active, false);

    // Section-following only applies to the grouped "All Items" view (not a single category or a search)
    const sections = Array.from(document.querySelectorAll('.menu-feed .section-block[id^="cat-"]'));
    if (!sections.length) return;

    chips.forEach(chip => chip.addEventListener('click', e => {
        e.preventDefault();
        if (chip.dataset.cat === 'all') {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        } else {
            document.getElementById('cat-' + chip.dataset.cat)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        highlight(chip.dataset.cat);
    }));

    // Highlight the section whose heading has passed under the sticky tabs
    let ticking = false;
    function onScroll() {
        ticking = false;
        const line = (nav ? nav.offsetHeight : 0) + (tabsBar ? tabsBar.offsetHeight : 0) + 24;
        let current = 'all';
        // Only sections still showing (a search can hide some)
        const visible = sections.filter(s => s.style.display !== 'none');
        for (const s of visible) {
            if (s.getBoundingClientRect().top <= line) current = s.id.replace('cat-', '');
        }
        // At the very bottom, the last section may never reach the line — select it anyway
        if (visible.length && window.innerHeight + window.scrollY >= root.scrollHeight - 2) {
            current = visible[visible.length - 1].id.replace('cat-', '');
        }
        const shown = row.querySelector('.cat-chip.active');
        if (!shown || shown.dataset.cat !== current) highlight(current);
    }
    window.addEventListener('scroll', () => {
        if (!ticking) { ticking = true; requestAnimationFrame(onScroll); }
    }, { passive: true });
    onScroll();
})();

/* ══════════════════════════════════════════════
   STATE
══════════════════════════════════════════════ */
let currentItemId   = null;
let currentItemPrice = 0;
let currentQty       = 1;

const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
const cartBadge       = document.getElementById('cartBadge');
const cartFabCount    = document.getElementById('cartFabCount');

/* ══════════════════════════════════════════════
   PROFILE DROPDOWN
══════════════════════════════════════════════ */
const profileBtn      = document.getElementById('profileBtn');
const profileDropdown = document.getElementById('profileDropdown');
profileBtn.addEventListener('click', () => {
    const open = profileDropdown.classList.toggle('open');
    profileBtn.setAttribute('aria-expanded', open);
});
document.addEventListener('click', (e) => {
    if (!profileBtn.contains(e.target) && !profileDropdown.contains(e.target)) {
        profileDropdown.classList.remove('open');
        profileBtn.setAttribute('aria-expanded', 'false');
    }
});

/* ══════════════════════════════════════════════
   BADGE UPDATE
══════════════════════════════════════════════ */
function updateBadge(count) {
    [cartBadge, cartFabCount].forEach(el => {
        el.textContent = count;
        if (count > 0) { el.style.display = ''; el.classList.add('bump'); setTimeout(() => el.classList.remove('bump'), 400); }
        else el.style.display = 'none';
    });
}
updateBadge({{ $cartCount }});

function formatMoney(n) { return '₱' + parseFloat(n).toLocaleString('en-PH', {minimumFractionDigits:2,maximumFractionDigits:2}); }

/* ══════════════════════════════════════════════
   CART API CALLS
══════════════════════════════════════════════ */
async function apiPost(url, data = {}) {
    const res = await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        body: JSON.stringify(data),
    });
    const json = await res.json().catch(() => ({}));
    if (!res.ok) throw new Error(json.message || 'Request failed.');
    return json;
}

/* ══════════════════════════════════════════════
   ITEM DETAIL MODAL
══════════════════════════════════════════════ */
const modal        = document.getElementById('itemModal');
const modalImg     = document.getElementById('modalImg');
const modalImgPh   = document.getElementById('modalImgPlaceholder');
const modalName    = document.getElementById('modalName');
const modalDesc    = document.getElementById('itemModalDesc');
const modalPrice   = document.getElementById('modalPrice');
const modalCat     = document.getElementById('modalCategory');
const modalTypeBadge = document.getElementById('modalTypeBadge');
const qtyVal       = document.getElementById('qtyVal');
const addToCartBtn = document.getElementById('addToCartBtn');
let addToCartTxt = document.getElementById('addToCartBtnText');
const modalQtyRow    = document.getElementById('modalQtyRow');
const modalStockNote = document.getElementById('modalStockNote');
const qtyIncBtn = document.getElementById('qtyInc');
const qtyDecBtn = document.getElementById('qtyDec');

let currentMaxQty = null; // null = unlimited (not RTC stock-tracked)
let currentItemName = '';

function openItemModal(id, name, desc, price, category, type, image, maxQty) {
    currentItemId    = id;
    currentItemName  = name;
    currentItemPrice = parseFloat(price);
    currentQty       = 1;
    currentMaxQty    = (maxQty === null || maxQty === undefined) ? null : Number(maxQty);

    if (image && !image.includes('placeholder')) {
        modalImg.src     = image;
        modalImg.alt     = name;
        modalImg.style.display = '';
        modalImgPh.style.display = 'none';
    } else {
        modalImg.style.display = 'none';
        modalImgPh.style.display = '';
    }

    modalName.textContent  = name;
    modalDesc.textContent  = desc || 'No description available.';
    modalPrice.textContent = formatMoney(price);
    modalCat.textContent   = category;

    if (type === 'beverage') {
        modalTypeBadge.textContent  = 'Beverage';
        modalTypeBadge.className    = 'modal-badge modal-badge-bev';
    } else {
        modalTypeBadge.textContent  = 'Food';
        modalTypeBadge.className    = 'modal-badge modal-badge-food';
    }

    qtyVal.textContent = 1;

    const soldOut = currentMaxQty !== null && currentMaxQty <= 0;
    modalQtyRow.style.display = soldOut ? 'none' : '';

    if (currentMaxQty !== null && currentMaxQty < 10) {
        modalStockNote.style.display = '';
        modalStockNote.className = 'modal-stock-note ' + (soldOut ? 'out' : 'low');
        modalStockNote.innerHTML = soldOut
            ? '<i class="fas fa-ban"></i> This item is currently sold out.'
            : '<i class="fas fa-triangle-exclamation"></i> Low stock — limited servings left.';
    } else {
        modalStockNote.style.display = 'none';
    }

    if (soldOut) {
        addToCartBtn.disabled = true;
        addToCartTxt.textContent = 'Sold Out';
    } else {
        addToCartBtn.disabled = false;
        updateModalAddBtn();
    }

    updateQtyButtonStates();
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    modal.classList.remove('open');
    document.body.style.overflow = '';
    currentItemId = null;
}

function updateModalAddBtn() {
    addToCartTxt.textContent = `Add to Cart — ${formatMoney(currentItemPrice * currentQty)}`;
}

function updateQtyButtonStates() {
    qtyDecBtn.disabled = currentQty <= 1;
    qtyIncBtn.disabled = currentMaxQty !== null && currentQty >= currentMaxQty;
}

document.getElementById('modalCloseBtn').addEventListener('click', closeModal);
modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });

qtyIncBtn.addEventListener('click', () => {
    const limit = currentMaxQty !== null ? Math.min(99, currentMaxQty) : 99;
    if (currentQty >= limit) { updateQtyButtonStates(); return; }

    const next  = currentQty + 1;
    const apply = () => { currentQty = next; qtyVal.textContent = currentQty; updateModalAddBtn(); updateQtyButtonStates(); };

    // Going up to 10, 20, 30…: make sure the customer really means to order that many
    if (next % 10 === 0) {
        openConfirmModal({
            title: `Order ${next} of this item?`,
            desc: `Are you sure you want to order ${next} × ${currentItemName}?`,
            confirmText: `Yes, make it ${next}`,
            onConfirm: () => { closeConfirmModal(); apply(); },
        });
        return;
    }
    apply();
});
qtyDecBtn.addEventListener('click', () => {
    if (currentQty > 1) { currentQty--; qtyVal.textContent = currentQty; updateModalAddBtn(); }
    updateQtyButtonStates();
});

addToCartBtn.addEventListener('click', async () => {
    if (!currentItemId) return;

    addToCartBtn.disabled = true;
    addToCartBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding…';

    try {
        const data = await apiPost('/cart/add', { menu_item_id: currentItemId, quantity: currentQty });
        updateBadge(data.count);
        closeModal();
        showToast(data.message || 'Added to cart!', 'success');
    } catch(e) {
        showToast(e.message || 'Failed to add item to cart.', 'error');
    } finally {
        addToCartBtn.disabled = false;
        addToCartBtn.innerHTML = `<i class="fas fa-cart-plus"></i><span id="addToCartBtnText">Add to Cart — ${formatMoney(currentItemPrice * currentQty)}</span>`;
        addToCartTxt = document.getElementById('addToCartBtnText');
    }
});

// Keyboard close
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') { closeModal(); }
});
</script>
@endsection
