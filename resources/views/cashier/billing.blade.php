@extends('layouts.cashier')

@section('title', 'Billing')

@section('styles')
<style>
    .billing-layout { display: grid; grid-template-columns: 1.3fr 1fr; gap: 1.25rem; align-items: start; }

    /* ── Left panel ──────────────────────────────────────────── */
    .search-bar { display: flex; gap: .6rem; margin-bottom: 1rem; }
    .search-input {
        flex: 1; border: 1.5px solid rgba(17,24,39,0.1); border-radius: 10px;
        padding: .68rem .9rem; font-size: .88rem; font-family: inherit; outline: none; transition: all .2s;
    }
    .search-input:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(220,38,38,0.08); }
    .search-select {
        border: 1.5px solid rgba(17,24,39,0.1); border-radius: 10px;
        padding: .68rem .7rem; font-size: .86rem; font-family: inherit; background: var(--white); outline: none; cursor: pointer;
    }

    .order-result {
        display: flex; align-items: center; justify-content: space-between; gap: .75rem;
        padding: .85rem 1rem; border-radius: 12px; border: 1.5px solid var(--border);
        margin-bottom: .6rem; cursor: pointer; transition: all .15s;
    }
    .order-result:hover { border-color: var(--primary); background: rgba(220,38,38,0.03); }
    .order-result.selected { border-color: var(--primary); background: rgba(220,38,38,0.06); }
    .order-result-number { font-weight: 800; color: var(--dark); font-size: .95rem; }
    .order-result-meta { font-size: .78rem; color: var(--muted); margin-top: .2rem; }
    .order-result-chip {
        display: inline-flex; align-items: center; gap: .3rem; background: rgba(17,24,39,0.06);
        border-radius: 50px; padding: .12rem .55rem; font-size: .72rem; font-weight: 600; margin-right: .35rem;
    }
    .order-result-status {
        font-size: .72rem; font-weight: 700; padding: .2rem .6rem; border-radius: 50px;
        white-space: nowrap;
    }
    .not-ready-box {
        text-align: center; padding: 2rem 1.25rem; background: rgba(17,24,39,0.03);
        border-radius: 12px; margin-top: .5rem;
    }
    .not-ready-box i { font-size: 1.8rem; color: var(--muted); margin-bottom: .7rem; display: block; }
    .not-ready-box p { color: var(--muted); font-size: .88rem; margin: 0; }
    .search-empty { text-align: center; color: var(--muted); padding: 2.5rem 1rem; font-size: .88rem; }
    .search-results { max-height: 360px; overflow-y: auto; padding-right: .25rem; }

    .billing-left { display: flex; flex-direction: column; gap: 1.25rem; min-width: 0; }
    input.no-spin::-webkit-outer-spin-button, input.no-spin::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    input.no-spin[type=number] { -moz-appearance: textfield; appearance: textfield; }
    .amount-limit-note { font-size: .75rem; color: var(--muted); margin-top: .3rem; }
    .detail-meta-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: .7rem; margin-bottom: 1.1rem; }
    .detail-meta-item { background: rgba(17,24,39,0.03); border-radius: 10px; padding: .6rem .8rem; }
    .detail-meta-label { font-size: .7rem; text-transform: uppercase; letter-spacing: .04em; color: var(--muted); font-weight: 700; }
    .detail-meta-value { font-size: .9rem; color: var(--dark); font-weight: 600; margin-top: .15rem; }

    .item-row { display: flex; align-items: center; gap: .8rem; padding: .7rem 0; border-bottom: 1px dashed var(--border); }
    .item-row:last-child { border-bottom: none; }
    .item-img { width: 46px; height: 46px; border-radius: 10px; object-fit: cover; flex-shrink: 0; background: rgba(17,24,39,0.05); }
    .item-info { flex: 1; min-width: 0; }
    .item-name { font-weight: 600; font-size: .9rem; color: var(--dark); }
    .item-unit { font-size: .78rem; color: var(--muted); }
    .item-qty { font-weight: 700; color: var(--primary); font-size: .85rem; flex-shrink: 0; padding: 0 .5rem; }
    .item-sub { font-weight: 700; font-size: .9rem; color: var(--dark); flex-shrink: 0; min-width: 80px; text-align: right; }

    .instructions-box {
        background: rgba(245,158,11,0.08); border: 1px solid rgba(245,158,11,0.25);
        border-radius: 10px; padding: .75rem .9rem; margin-top: 1rem; font-size: .86rem; color: #92400E;
    }
    .empty-left { text-align: center; color: var(--muted); padding: 3rem 1rem; }
    .empty-left i { font-size: 2.2rem; margin-bottom: .75rem; display: block; color: rgba(17,24,39,0.15); }

    /* ── Right panel (billing summary) ──────────────────────── */
    .billing-summary-row { display: flex; justify-content: space-between; font-size: .9rem; padding: .5rem 0; }
    .billing-summary-row.total { font-size: 1.15rem; font-weight: 800; border-top: 1.5px solid var(--border); margin-top: .5rem; padding-top: .85rem; }
    .billing-summary-row .neg { color: var(--primary); }
    .billing-summary-row.sub { font-size: .8rem; color: var(--muted); padding: .15rem 0 .15rem 1rem; }

    .form-group { margin-bottom: 1.1rem; }
    .form-label { display: block; font-size: .82rem; font-weight: 700; color: var(--dark); margin-bottom: .4rem; }
    .form-select, .form-input {
        width: 100%; border: 1.5px solid rgba(17,24,39,0.1); border-radius: 10px;
        padding: .65rem .85rem; font-size: .88rem; font-family: inherit; outline: none; transition: all .2s;
        background: var(--white);
    }
    .form-select:focus, .form-input:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(220,38,38,0.08); }
    .form-input.has-error { border-color: #EF4444; }
    .field-error { color: #EF4444; font-size: .78rem; margin-top: .35rem; }
    .field-hint { color: var(--muted); font-size: .76rem; margin-top: .35rem; }

    .pay-method-row { display: grid; grid-template-columns: 1fr 1fr; gap: .6rem; }
    .pay-method-option { display: none; }
    .pay-method-label {
        display: flex; flex-direction: column; align-items: center; gap: .3rem;
        border: 1.5px solid rgba(17,24,39,0.1); border-radius: 10px; padding: .75rem .5rem;
        cursor: pointer; transition: all .15s; text-align: center;
    }
    .pay-method-label i { font-size: 1.1rem; color: var(--muted); }
    .pay-method-label span { font-size: .8rem; font-weight: 600; color: var(--muted); }
    .pay-method-option:checked + .pay-method-label { border-color: var(--primary); background: rgba(220,38,38,0.05); }
    .pay-method-option:checked + .pay-method-label i,
    .pay-method-option:checked + .pay-method-label span { color: var(--primary); }
    .pay-method-option:disabled + .pay-method-label { opacity: .45; cursor: not-allowed; }

    .change-box { background: rgba(22,163,74,0.08); border: 1px solid rgba(22,163,74,0.25); border-radius: 10px; padding: .8rem 1rem; margin-top: .5rem; }
    .change-box.insufficient { background: rgba(220,38,38,0.08); border-color: rgba(220,38,38,0.25); }
    .change-label { font-size: .78rem; color: var(--muted); font-weight: 600; }
    .change-value { font-size: 1.3rem; font-weight: 800; color: #16A34A; }
    .change-value.insufficient { color: var(--primary); }

    .special-discount-box { margin-top: -.4rem; margin-bottom: 1.1rem; }
    .special-status-box {
        border-radius: 10px; padding: .75rem .9rem; margin-top: .6rem; font-size: .84rem;
        display: flex; align-items: flex-start; gap: .55rem; line-height: 1.5;
    }
    .special-status-box.pending   { background: rgba(245,158,11,0.08); border: 1px solid rgba(245,158,11,0.3); color: #92400E; }
    .special-status-box.approved  { background: rgba(22,163,74,0.08);  border: 1px solid rgba(22,163,74,0.25); color: #15803D; }
    .special-status-box.rejected  { background: rgba(220,38,38,0.08); border: 1px solid rgba(220,38,38,0.25); color: #B91C1C; }
    .special-status-box .link-btn { background: none; border: none; text-decoration: underline; cursor: pointer; font-size: .82rem; padding: 0; font-family: inherit; color: inherit; }

    .action-buttons { display: flex; flex-direction: column; gap: .6rem; margin-top: 1.25rem; }
    .action-buttons-row { display: flex; gap: .6rem; }

    .receipt-success { text-align: center; padding: 1rem 0; }
    .receipt-success i { font-size: 2.5rem; color: #16A34A; margin-bottom: .6rem; }
    .receipt-success h3 { margin: 0 0 .3rem; }
    .receipt-success p { color: var(--muted); font-size: .88rem; margin: 0 0 1.2rem; }

    .gcash-qr-box { text-align: center; margin-top: 1.25rem; }
    .gcash-qr-box canvas { border: 1.5px solid var(--border); border-radius: 12px; padding: .5rem; background: #fff; }
    .gcash-qr-hint { font-size: .82rem; color: var(--muted); margin-top: .8rem; }
    .gcash-qr-status { font-size: .86rem; font-weight: 600; color: var(--dark); margin-top: .9rem; display: flex; align-items: center; justify-content: center; gap: .55rem; }
    .gcash-qr-status.is-error { color: var(--primary); }

    .spin {
        width: 15px; height: 15px; border: 2px solid rgba(255,255,255,.4);
        border-top-color: #fff; border-radius: 50%; animation: spin .6s linear infinite; display: inline-block;
    }
    .spin.dark { border: 2px solid rgba(17,24,39,.15); border-top-color: var(--primary); }
    @keyframes spin { to { transform: rotate(360deg); } }

    @media (max-width: 1100px) { .billing-layout { grid-template-columns: 1fr; } }

    /* ── Receipt pop-up: the receipt opens over the billing page instead of a new tab ── */
    .receipt-modal-box {
        background: var(--white); border-radius: 20px; width: 100%; max-width: 480px;
        max-height: calc(100vh - 2rem); display: flex; flex-direction: column;
        box-shadow: 0 24px 64px rgba(0,0,0,0.2); animation: modalIn .3s cubic-bezier(.22,.68,0,1.2) both;
    }
    .receipt-modal-head {
        display: flex; align-items: center; justify-content: space-between;
        padding: 1rem 1.25rem; border-bottom: 1px solid var(--border);
    }
    .receipt-modal-head h3 { margin: 0; font-size: 1rem; font-weight: 700; display: flex; align-items: center; gap: .5rem; }
    .receipt-modal-head h3 i { color: var(--primary); }
    .receipt-modal-close {
        width: 34px; height: 34px; border-radius: 10px; border: none; cursor: pointer;
        background: rgba(17,24,39,0.06); color: var(--dark); font-size: 1rem;
    }
    .receipt-modal-close:hover { background: rgba(17,24,39,0.12); }
    .receipt-modal-body { position: relative; overflow: hidden; }
    /* Height is set to the receipt's own height once it loads (fitReceiptFrame) */
    .receipt-modal-body iframe { width: 100%; height: 420px; border: 0; display: block; }
    .receipt-modal-loading {
        position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; gap: .6rem;
        background: var(--white); color: var(--muted); font-size: .88rem;
    }
    .receipt-modal-actions { display: flex; gap: .6rem; padding: 1rem 1.25rem; border-top: 1px solid var(--border); }
    .receipt-modal-actions .btn { flex: 1; justify-content: center; }
</style>
@endsection

@section('content')

<div class="billing-layout">

    <!-- ── Left column: Order Search card, then a separate Order Details card ── -->
    <div class="billing-left">
        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-magnifying-glass"></i> Order Search</h3></div>
            <div class="card-body">
                <div class="search-bar">
                    <input type="text" id="searchInput" class="search-input"
                           placeholder="Search order #, customer name, or table number...">
                    <select id="typeFilter" class="search-select">
                        <option value="">All Types</option>
                        <option value="dine_in">Dine-In</option>
                        <option value="takeout">Take-Out</option>
                        <option value="online">Online</option>
                    </select>
                </div>
                <div class="search-results" id="searchResults"></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-receipt"></i> Order Details</h3></div>
            <div class="card-body">
                <div class="order-detail-box" id="orderDetailBox" style="display:none"></div>
                <div class="empty-left" id="emptyLeft">
                    <i class="fas fa-receipt"></i>
                    Select an order from the search results to begin billing.
                </div>
            </div>
        </div>
    </div>

    <!-- ── Right Panel: Billing Summary ── -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-calculator"></i> Billing Summary</h3>
            {{-- Bill for the table before paying; shown only while an order is ready to bill --}}
            <button type="button" class="btn btn-outline" id="printBillBtn" onclick="openBillModal()" style="display:none;padding:.4rem .85rem;font-size:.8rem">
                <i class="fas fa-print"></i> Print Bill
            </button>
        </div>
        <div class="card-body" id="billingPanel">
            <div class="empty-left"><i class="fas fa-hand-pointer"></i>No order selected yet.</div>
        </div>
    </div>
</div>

{{-- Receipt pop-up: the receipt page is shown here (in pop-up mode), so the cashier never leaves billing --}}
<div class="modal-overlay" id="receiptModal" role="dialog" aria-modal="true" aria-labelledby="receiptModalTitle">
    <div class="receipt-modal-box">
        <div class="receipt-modal-head">
            <h3 id="receiptModalTitle"><i class="fas fa-receipt"></i> Receipt</h3>
            <button type="button" class="receipt-modal-close" onclick="closeReceiptModal()" aria-label="Close"><i class="fas fa-xmark"></i></button>
        </div>
        <div class="receipt-modal-body">
            <iframe id="receiptFrame" title="Receipt" scrolling="no"></iframe>
            <div class="receipt-modal-loading" id="receiptLoading"><span class="spin dark"></span> Loading receipt...</div>
        </div>
        <div class="receipt-modal-actions">
            <button type="button" class="btn btn-primary" id="receiptPrintBtn" onclick="printReceiptFrame()" disabled><i class="fas fa-print"></i> Print Receipt</button>
            <button type="button" class="btn btn-outline" id="receiptPdfBtn" onclick="saveReceiptPdf()" disabled title="Choose “Save as PDF” as the printer"><i class="fas fa-file-pdf"></i> Save as PDF</button>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="{{ asset('js/thermal-printer.js') }}?v={{ filemtime(public_path('js/thermal-printer.js')) }}"></script>
<script>
    const MENU_PLACEHOLDER = "{{ asset('images/menu-placeholder.png') }}";
    const ORDERS_URL     = "{{ route('cashier.orders.index') }}";
    const DISCOUNTS_URL  = "{{ route('cashier.discounts.index') }}";
    const GCASH_INTENTS_BASE_URL = "{{ url('/cashier/gcash-intents') }}";
    const PRESELECT_ORDER = @json($preselectedOrderId);
    const PRESELECT_Q      = @json(request()->query('q'));

    let discountsCache = [];
    let currentOrder = null;
    let searchDebounce = null;
    let currentGcashIntentId = null;
    let gcashPollTimer = null;
    let specialDiscountState = null;
    let specialDiscountPollTimer = null;
    let orderBoardPollTimer = null;

    /* ── Search ── */
    async function searchOrders() {
        const q = document.getElementById('searchInput').value.trim();
        const type = document.getElementById('typeFilter').value;
        const params = new URLSearchParams();
        if (q) params.set('q', q);
        if (type) params.set('type', type);

        try {
            const res = await fetch(`${ORDERS_URL}?${params.toString()}`, { headers: { Accept: 'application/json' } });
            const data = await res.json();
            renderSearchResults(data.orders);
        } catch (e) {
            console.error('Failed to search orders', e);
        }
    }

    function renderSearchResults(orders) {
        const container = document.getElementById('searchResults');
        if (!orders.length) {
            container.innerHTML = '<div class="search-empty">No unpaid orders match your search.</div>';
            return;
        }
        container.innerHTML = orders.map(o => `
            <div class="order-result ${currentOrder && currentOrder.id === o.id ? 'selected' : ''}" onclick="selectOrder(${o.id})">
                <div>
                    <div class="order-result-number">#${o.order_number}</div>
                    <div class="order-result-meta">
                        <span class="order-result-chip"><i class="fas fa-user"></i> ${o.customer_name}</span>
                        <span class="order-result-chip">${o.order_type_label}${o.table_number ? ' · Table ' + o.table_number : ''}</span>
                        <span class="order-result-chip"><i class="fas fa-clock"></i> ${new Date(o.created_at).toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit', hour12: true })}</span>
                        ${o.is_fully_paid_online ? '<span class="order-result-chip" style="background:rgba(22,163,74,.12);color:#15803D"><i class="fas fa-circle-check"></i> Fully Paid</span>' : ''}
                    </div>
                </div>
                <div class="order-result-status" style="background:${o.status_color}1a;color:${o.status_color}">${o.status_label}</div>
            </div>
        `).join('');
    }

    document.getElementById('searchInput').addEventListener('input', () => {
        clearTimeout(searchDebounce);
        searchDebounce = setTimeout(searchOrders, 300);
    });
    document.getElementById('typeFilter').addEventListener('change', searchOrders);

    /* ── Select & load an order ── */
    async function selectOrder(orderId) {
        stopGcashPolling();
        currentGcashIntentId = null;
        stopSpecialDiscountPolling();
        specialDiscountState = null;
        try {
            const res = await fetch(`${ORDERS_URL}/${orderId}`, { headers: { Accept: 'application/json' } });
            if (!res.ok) {
                const err = await res.json().catch(() => ({}));
                showToast(err.message || 'This order is no longer available for billing.', 'error');
                searchOrders();
                return;
            }
            const data = await res.json();
            currentOrder = data.order;
            renderOrderDetail(currentOrder);
            renderBillingPanel(currentOrder);
            searchOrders();
        } catch (e) {
            showToast('Failed to load order details.', 'error');
        }
    }

    function renderOrderDetail(order) {
        document.getElementById('emptyLeft').style.display = 'none';
        const box = document.getElementById('orderDetailBox');
        box.style.display = 'block';

        const itemsHtml = order.items.map(item => `
            <div class="item-row">
                <img class="item-img" src="${item.image_url || MENU_PLACEHOLDER}" alt="" onerror="this.src='${MENU_PLACEHOLDER}'">
                <div class="item-info">
                    <div class="item-name">${item.name}</div>
                    <div class="item-unit">${formatPeso(item.price)} each</div>
                </div>
                <div class="item-qty">×${item.quantity}</div>
                <div class="item-sub">${formatPeso(item.subtotal)}</div>
            </div>
        `).join('');

        box.innerHTML = `
            <div class="detail-meta-grid">
                <div class="detail-meta-item"><div class="detail-meta-label">Order Number</div><div class="detail-meta-value">#${order.order_number}</div></div>
                <div class="detail-meta-item"><div class="detail-meta-label">Customer</div><div class="detail-meta-value">${order.customer_name}</div></div>
                <div class="detail-meta-item"><div class="detail-meta-label">Order Type</div><div class="detail-meta-value">${order.order_type_label}${order.table_number ? ' · Table ' + order.table_number : ''}</div></div>
                <div class="detail-meta-item"><div class="detail-meta-label">Total Items</div><div class="detail-meta-value">${order.item_count}</div></div>
            </div>
            <div class="detail-meta-label" style="margin-bottom:.5rem">Ordered Items</div>
            ${itemsHtml}
            ${order.special_instructions ? `<div class="instructions-box"><i class="fas fa-circle-info"></i> ${order.special_instructions}</div>` : ''}
        `;
    }

    /* ── Billing panel (right side) ── */
    // Fetched fresh for every bill opened: this screen stays open all day, so a discount the
    // admin deactivates (or adds) must show up without reloading. Keeps the last list if offline.
    async function ensureDiscountsLoaded() {
        try {
            const res = await fetch(DISCOUNTS_URL, { headers: { Accept: 'application/json' } });
            const data = await res.json();
            discountsCache = data.discounts;
        } catch (e) {
            // keep whatever was loaded last
        }
        return discountsCache;
    }

    async function renderBillingPanel(order) {
        const panel = document.getElementById('billingPanel');
        setPrintBillVisible(false);   // shown again below once the payment form is up

        if (!order.is_awaiting_payment) {
            panel.innerHTML = `
                <div class="not-ready-box">
                    <i class="fas fa-kitchen-set"></i>
                    <p><strong>Order #${order.order_number}</strong> is still <strong>${order.status_label}</strong> in the kitchen.<br>
                    Billing becomes available once it's marked Ready.</p>
                </div>
                <div class="action-buttons">
                    <button type="button" class="btn btn-outline btn-block" onclick="cancelBilling()">
                        <i class="fas fa-xmark"></i> Close
                    </button>
                </div>
            `;
            return;
        }

        // Paid in full online: nothing to collect, so no payment form — just print the receipt
        if (order.is_fully_paid_online) {
            panel.innerHTML = `
                <div class="billing-summary-row"><span>Subtotal</span><span>${formatPeso(order.subtotal)}</span></div>
                <div class="billing-summary-row"><span>Paid Online (GCash)</span><span class="neg">- ${formatPeso(order.amount_paid_online)}</span></div>
                <div class="billing-summary-row total"><span>Balance Due</span><span>${formatPeso(0)}</span></div>
                <div class="receipt-success" style="padding:1.25rem 0 0">
                    <i class="fas fa-circle-check"></i>
                    <h3>Fully Paid Online</h3>
                    <p>The customer already paid for Order #${order.order_number} in full through GCash. There's nothing to collect — just print the receipt.</p>
                    <div class="action-buttons">
                        <button type="button" class="btn btn-primary btn-block" id="printPrepaidBtn" onclick="printPrepaidReceipt()">
                            <i class="fas fa-print"></i> Print Receipt
                        </button>
                        <button type="button" class="btn btn-outline btn-block" onclick="cancelBilling()">
                            <i class="fas fa-xmark"></i> Close
                        </button>
                    </div>
                </div>
            `;
            return;
        }

        await ensureDiscountsLoaded();
        // A discount with a minimum purchase only appears once the order's subtotal reaches it
        const discountOptions = discountsCache
            .filter(d => d.minimum_purchase === null || order.subtotal >= d.minimum_purchase)
            .map(d => {
                const label = d.is_special ? `${d.name} (Cashier-Requested Amount)` : `${d.name} (${d.formatted_value})`;
                return `<option value="${d.id}">${label}</option>`;
            }).join('');

        // Discounts are for walk-in orders only. For an online order the dropdown stays in the
        // page, hidden on "No Discount", because the rest of the screen still reads it.
        // Menu prices already include 12% VAT — split the subtotal the same way the receipt does
        // (VATable Sales = subtotal ÷ 1.12, in centavos rounded half up; VAT is the rest)
        const subtotalC = Math.round(order.subtotal * 100);
        const vatableC = Math.floor((2 * subtotalC * 100 + 112) / 224);
        panel.innerHTML = `
            <div id="summarySubtotal" class="billing-summary-row"><span>Subtotal</span><span>${formatPeso(order.subtotal)}</span></div>
            <div class="billing-summary-row sub"><span>VATable Sales</span><span>${formatPeso(vatableC / 100)}</span></div>
            <div class="billing-summary-row sub"><span>VAT (12%)</span><span>${formatPeso((subtotalC - vatableC) / 100)}</span></div>
            <div id="summaryPaidOnlineRow" class="billing-summary-row" style="display:none"><span>Paid Online (GCash)</span><span class="neg">- <span id="summaryPaidOnlineAmt">₱0.00</span></span></div>
            <div id="summaryVatRow" class="billing-summary-row" style="display:none"><span>Less VAT (12%) · VAT-exempt</span><span class="neg">- <span id="summaryVatAmt">₱0.00</span></span></div>
            <div id="summaryDiscountRow" class="billing-summary-row" style="display:none"><span>Less Discount</span><span class="neg">- <span id="summaryDiscountAmt">₱0.00</span></span></div>
            <div class="billing-summary-row total"><span id="summaryGrandTotalLabel">Grand Total</span><span id="summaryGrandTotal">${formatPeso(order.subtotal)}</span></div>

            ${order.order_type === 'online' ? `
            <div class="amount-limit-note" style="margin-top:1.25rem"><i class="fas fa-circle-info"></i> Discounts apply to walk-in orders only, so this online order is billed without one.</div>
            ` : ''}
            <div class="form-group" style="margin-top:1.25rem;${order.order_type === 'online' ? 'display:none' : ''}">
                <label class="form-label"><i class="fas fa-tag"></i> Discount</label>
                <select class="form-select" id="discountSelect">
                    <option value="">No Discount</option>
                    ${discountOptions}
                </select>
            </div>

            <div id="specialDiscountBox" class="special-discount-box" style="display:none">
                <div id="specialDiscountForm">
                    <label class="form-label"><i class="fas fa-peso-sign"></i> Amount to Deduct</label>
                    <input type="number" class="form-input" id="specialDiscountAmount" min="0.01" step="0.01" placeholder="0.00">
                    <label class="form-label" style="margin-top:.6rem"><i class="fas fa-comment"></i> Reason <span style="font-weight:400;color:var(--muted)">(optional)</span></label>
                    <input type="text" class="form-input" id="specialDiscountReason" maxlength="500" placeholder="e.g. Manager's goodwill discount">
                    <button type="button" class="btn btn-outline btn-block" style="margin-top:.6rem" onclick="submitSpecialDiscountRequest()">
                        <i class="fas fa-paper-plane"></i> Request Approval
                    </button>
                </div>
                <div id="specialDiscountStatusBox" style="display:none"></div>
            </div>

            <div class="form-group">
                <label class="form-label"><i class="fas fa-money-bill-wave"></i> Payment Method</label>
                <div class="pay-method-row">
                    <input type="radio" name="paymentMethod" id="payCash" class="pay-method-option" value="cash" checked>
                    <label for="payCash" class="pay-method-label"><i class="fas fa-money-bill"></i><span>Cash</span></label>

                    <input type="radio" name="paymentMethod" id="payCashless" class="pay-method-option" value="cashless">
                    <label for="payCashless" class="pay-method-label"><i class="fas fa-qrcode"></i><span>GCash (Scan QR)</span></label>
                </div>
            </div>

            <div class="form-group" id="amountReceivedGroup">
                <label class="form-label"><i class="fas fa-hand-holding-dollar"></i> Amount Received</label>
                <input type="number" class="form-input no-spin" id="amountReceivedInput" min="0" max="999999.99" step="0.01" placeholder="0.00" inputmode="decimal">
                <div class="amount-limit-note" id="amountLimitNote" style="display:none"><i class="fas fa-circle-info"></i> Up to ₱999,999.99 (6 digits and 2 decimals).</div>
                <div class="field-error" id="paymentError" style="display:none">Insufficient payment amount.</div>
                <div class="change-box" id="changeBox" style="display:none">
                    <div class="change-label">Change</div>
                    <div class="change-value" id="changeValue">₱0.00</div>
                </div>
            </div>

            <div class="action-buttons" id="mainActionButtons">
                <button type="button" class="btn btn-primary btn-block" id="primaryActionBtn" onclick="handlePrimaryAction()">
                    <i class="fas fa-check"></i> <span id="primaryActionLabel">Confirm Payment</span>
                </button>
                <button type="button" class="btn btn-outline btn-block" onclick="cancelBilling()">
                    <i class="fas fa-xmark"></i> Cancel
                </button>
            </div>

            <div class="gcash-qr-box" id="gcashQrBox" style="display:none">
                <canvas id="gcashQrCanvas" style="display:none"></canvas>
                <img id="gcashQrImage" alt="Scan to pay" style="display:none;max-width:220px;width:100%;border:1.5px solid var(--border);border-radius:12px;padding:.5rem;background:#fff">
                <div class="gcash-qr-hint">Ask the customer to scan this with their GCash app or phone camera.</div>
                <div class="gcash-qr-status" id="gcashQrStatus"></div>
                <div class="action-buttons" id="gcashQrActions">
                    <button type="button" class="btn btn-outline btn-block" onclick="cancelGcashIntent()">
                        <i class="fas fa-xmark"></i> Cancel GCash Payment
                    </button>
                </div>
            </div>
        `;

        setPrintBillVisible(true);
        document.getElementById('discountSelect').addEventListener('change', onDiscountSelectChange);
        // Amount Received: at most 6 digits before the decimal point and 2 after (max ₱999,999.99).
        // A number box ignores maxlength, so extra digits are trimmed as they're typed.
        const amountInput = document.getElementById('amountReceivedInput');
        amountInput.addEventListener('input', () => {
            const raw = amountInput.value;
            const m = raw.match(/^(\d*)(?:\.(\d*))?$/);
            if (m) {
                const whole = m[1].slice(0, 6), dec = m[2] !== undefined ? m[2].slice(0, 2) : null;
                const trimmed = whole + (dec !== null && raw.includes('.') ? '.' + dec : '');
                const tooLong = m[1].length > 6 || (m[2] || '').length > 2;
                if (tooLong) amountInput.value = trimmed;
                document.getElementById('amountLimitNote').style.display = tooLong ? 'block' : 'none';
            }
            recomputeTotals();
        });
        // Don't let the mouse wheel or minus/exponent keys change the amount
        amountInput.addEventListener('wheel', () => { if (document.activeElement === amountInput) amountInput.blur(); }, { passive: true });
        amountInput.addEventListener('keydown', (e) => { if (['-', '+', 'e', 'E'].includes(e.key)) e.preventDefault(); });
        document.querySelectorAll('input[name="paymentMethod"]').forEach(el => el.addEventListener('change', recomputeTotals));

        recomputeTotals();
    }

    function currentDiscount() {
        const id = document.getElementById('discountSelect')?.value;
        if (!id) return null;
        return discountsCache.find(d => String(d.id) === String(id)) || null;
    }

    /* ── Special Discount (cashier-requested amount, admin-approved) ── */
    async function onDiscountSelectChange() {
        stopSpecialDiscountPolling();
        specialDiscountState = null;
        const discount = currentDiscount();
        const box = document.getElementById('specialDiscountBox');

        if (discount && discount.is_special) {
            box.style.display = 'block';
            document.getElementById('specialDiscountAmount').value = '';
            document.getElementById('specialDiscountReason').value = '';
            await refreshSpecialDiscountStatus();
        } else {
            box.style.display = 'none';
        }
        recomputeTotals();
    }

    async function refreshSpecialDiscountStatus() {
        if (!currentOrder) return;
        try {
            const res = await fetch(`${ORDERS_URL}/${currentOrder.id}/special-discount-request`, { headers: { Accept: 'application/json' } });
            const data = await res.json();
            applySpecialDiscountState(data.request);
        } catch (e) {
            // Transient network hiccup — leave state as-is; the next poll (if any) retries.
        }
    }

    function applySpecialDiscountState(request) {
        specialDiscountState = request;
        renderSpecialDiscountStatus();
        if (request && request.status === 'pending') {
            startSpecialDiscountPolling();
        } else {
            stopSpecialDiscountPolling();
        }
        recomputeTotals();
    }

    function renderSpecialDiscountStatus() {
        const formBox = document.getElementById('specialDiscountForm');
        const statusBox = document.getElementById('specialDiscountStatusBox');
        const req = specialDiscountState;

        if (!req || req.status === 'rejected') {
            formBox.style.display = 'block';
            if (req && req.status === 'rejected') {
                statusBox.style.display = 'flex';
                statusBox.className = 'special-status-box rejected';
                statusBox.innerHTML = `<i class="fas fa-circle-xmark"></i><div>The admin rejected this request${req.rejection_reason ? ': “' + req.rejection_reason + '”' : '.'} You may request a new amount.</div>`;
            } else {
                statusBox.style.display = 'none';
            }
            return;
        }

        formBox.style.display = 'none';
        statusBox.style.display = 'flex';
        if (req.status === 'pending') {
            statusBox.className = 'special-status-box pending';
            statusBox.innerHTML = `<span class="spin dark"></span><div>Waiting for admin approval of ${formatPeso(req.requested_amount)}…
                <button type="button" class="link-btn" onclick="cancelSpecialDiscountRequest()">Cancel request</button></div>`;
        } else if (req.status === 'approved') {
            statusBox.className = 'special-status-box approved';
            statusBox.innerHTML = `<i class="fas fa-circle-check"></i><div>Approved — ${formatPeso(req.requested_amount)} will be deducted from this bill.</div>`;
        }
    }

    async function submitSpecialDiscountRequest() {
        const discount = currentDiscount();
        if (!discount || !currentOrder) return;

        const amount = parseFloat(document.getElementById('specialDiscountAmount').value) || 0;
        if (amount <= 0) {
            showToast('Please enter an amount to request.', 'error');
            return;
        }

        const payload = {
            discount_id: discount.id,
            amount: amount,
            reason: document.getElementById('specialDiscountReason').value || null,
        };

        try {
            const res = await fetch(`${ORDERS_URL}/${currentOrder.id}/special-discount-request`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, Accept: 'application/json' },
                body: JSON.stringify(payload),
            });
            const data = await res.json();

            if (!res.ok) {
                showToast(data.message || 'Failed to submit special discount request.', 'error');
                return;
            }

            showToast(data.message, 'success');
            applySpecialDiscountState(data.request);
        } catch (e) {
            showToast('Failed to submit special discount request.', 'error');
        }
    }

    async function cancelSpecialDiscountRequest() {
        if (!specialDiscountState || !currentOrder) return;
        const requestId = specialDiscountState.id;

        try {
            await fetch(`${ORDERS_URL}/${currentOrder.id}/special-discount-request/${requestId}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken, Accept: 'application/json' },
            });
        } catch (e) {
            // Nothing to do — it will simply stay pending until the admin acts on it.
        }

        applySpecialDiscountState(null);
    }

    function startSpecialDiscountPolling() {
        stopSpecialDiscountPolling();
        specialDiscountPollTimer = setInterval(refreshSpecialDiscountStatus, 5000);
    }

    function stopSpecialDiscountPolling() {
        if (specialDiscountPollTimer) {
            clearInterval(specialDiscountPollTimer);
            specialDiscountPollTimer = null;
        }
    }

    /** numerator ÷ denominator rounded to a whole number, halves up — same as Invoice::divideHalfUp */
    function divideHalfUp(numerator, denominator) {
        return Math.floor((2 * numerator + denominator) / (2 * denominator));
    }

    /**
     * Senior Citizen / PWD (VAT-exempt): the 12% VAT comes off first, then the discount applies
     * to what's left. Worked out in whole centavos exactly like Discount::reductionsFor, so the
     * screen always shows what the server will charge.
     */
    function vatExemptReductions(subtotal, discount) {
        const subtotalC = Math.round(subtotal * 100);
        const baseC = divideHalfUp(subtotalC * 100, 112);
        let discountC = discount.type === 'percentage'
            ? divideHalfUp(baseC * Math.round(discount.value * 100), 10000)
            : Math.round(discount.value * 100);
        if (discount.maximum_discount !== null) discountC = Math.min(discountC, Math.round(discount.maximum_discount * 100));
        discountC = Math.min(discountC, baseC);
        return { vatExemption: (subtotalC - baseC) / 100, discountAmount: discountC / 100 };
    }

    function recomputeTotals() {
        if (!currentOrder) return;
        const subtotal = currentOrder.subtotal;
        const alreadyPaidOnline = currentOrder.amount_paid_online || 0;
        const discount = currentDiscount();

        let discountAmount = 0;
        let vatExemption = 0;
        let specialAwaitingApproval = false;
        if (discount && discount.is_special) {
            if (specialDiscountState && specialDiscountState.status === 'approved') {
                discountAmount = Math.min(specialDiscountState.requested_amount, subtotal);
            } else {
                specialAwaitingApproval = true;
            }
        } else if (discount && discount.vat_exempt) {
            ({ vatExemption, discountAmount } = vatExemptReductions(subtotal, discount));
        } else if (discount) {
            discountAmount = discount.type === 'percentage'
                ? subtotal * (discount.value / 100)
                : discount.value;
            if (discount.maximum_discount !== null) discountAmount = Math.min(discountAmount, discount.maximum_discount);
            discountAmount = Math.min(discountAmount, subtotal);
        }

        const fullTotal = Math.max(Math.round((subtotal - vatExemption - discountAmount) * 100) / 100, 0);
        const amountDue = Math.max(fullTotal - alreadyPaidOnline, 0);

        document.getElementById('summaryPaidOnlineRow').style.display = alreadyPaidOnline > 0 ? 'flex' : 'none';
        document.getElementById('summaryPaidOnlineAmt').textContent = formatPeso(alreadyPaidOnline);
        document.getElementById('summaryVatRow').style.display = vatExemption > 0 ? 'flex' : 'none';
        document.getElementById('summaryVatAmt').textContent = formatPeso(vatExemption);
        document.getElementById('summaryDiscountRow').style.display = discountAmount > 0 ? 'flex' : 'none';
        document.getElementById('summaryDiscountAmt').textContent = formatPeso(discountAmount);
        document.getElementById('summaryGrandTotalLabel').textContent = alreadyPaidOnline > 0 ? 'Balance Due' : 'Grand Total';
        document.getElementById('summaryGrandTotal').textContent = formatPeso(amountDue);

        const isCash = document.getElementById('payCash').checked;
        document.getElementById('amountReceivedGroup').style.display = isCash ? 'block' : 'none';

        const primaryLabel = document.getElementById('primaryActionLabel');
        const primaryIcon = document.querySelector('#primaryActionBtn i');
        const primaryBtn = document.getElementById('primaryActionBtn');
        if (primaryLabel) primaryLabel.textContent = isCash ? 'Confirm Payment' : 'Generate GCash QR Code';
        if (primaryIcon) primaryIcon.className = isCash ? 'fas fa-check' : 'fas fa-qrcode';
        if (primaryBtn) primaryBtn.disabled = specialAwaitingApproval;

        const amountReceivedInput = document.getElementById('amountReceivedInput');
        const amountReceived = parseFloat(amountReceivedInput.value) || 0;
        const changeBox = document.getElementById('changeBox');
        const paymentError = document.getElementById('paymentError');

        if (isCash && amountReceivedInput.value !== '') {
            const change = amountReceived - amountDue;
            if (change < 0) {
                changeBox.style.display = 'none';
                paymentError.style.display = 'block';
            } else {
                paymentError.style.display = 'none';
                changeBox.style.display = 'block';
                changeBox.classList.remove('insufficient');
                document.getElementById('changeValue').classList.remove('insufficient');
                document.getElementById('changeValue').textContent = formatPeso(change);
            }
        } else {
            changeBox.style.display = 'none';
            paymentError.style.display = 'none';
        }
    }

    function cancelBilling() {
        stopGcashPolling();
        currentGcashIntentId = null;
        stopSpecialDiscountPolling();
        specialDiscountState = null;
        currentOrder = null;
        setPrintBillVisible(false);
        document.getElementById('orderDetailBox').style.display = 'none';
        document.getElementById('orderDetailBox').innerHTML = '';
        document.getElementById('emptyLeft').style.display = 'block';
        document.getElementById('billingPanel').innerHTML = '<div class="empty-left"><i class="fas fa-hand-pointer"></i>No order selected yet.</div>';
        searchOrders();
    }

    function confirmPayment() {
        if (!currentOrder) return;

        const isCash = document.getElementById('payCash').checked;
        const grandTotalText = document.getElementById('summaryGrandTotal').textContent;
        const discount = currentDiscount();

        if (isCash) {
            const amountReceived = parseFloat(document.getElementById('amountReceivedInput').value) || 0;
            const grandTotal = parseFloat(grandTotalText.replace(/[^0-9.]/g, ''));
            if (amountReceived < grandTotal) {
                showToast('Insufficient payment amount.', 'error');
                return;
            }
        }

        if (specialDiscountBlocksPayment(discount)) {
            showToast('This special discount must be approved by an admin before you can complete payment.', 'error');
            return;
        }

        openConfirmModal({
            title: 'Complete Payment?',
            desc: `Are you sure you want to complete this payment transaction for Order #${currentOrder.order_number} totaling ${grandTotalText}?`,
            confirmText: 'Complete Payment',
            onConfirm: submitPayment,
        });
    }

    async function submitPayment() {
        const isCash = document.getElementById('payCash').checked;
        const discount = currentDiscount();
        const payload = {
            payment_method: isCash ? 'cash' : 'cashless',
            discount_id: discount ? discount.id : null,
            amount_received: isCash ? (parseFloat(document.getElementById('amountReceivedInput').value) || 0) : null,
        };

        try {
            const res = await fetch(`${ORDERS_URL}/${currentOrder.id}/payment`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, Accept: 'application/json' },
                body: JSON.stringify(payload),
            });
            const data = await res.json();
            closeConfirmModal();

            if (!res.ok) {
                showToast(data.message || 'Failed to process payment.', 'error');
                return;
            }

            showToast(data.message, 'success');
            renderPaymentSuccess(data.receipt_url);
        } catch (e) {
            closeConfirmModal();
            showToast('Failed to process payment.', 'error');
        }
    }

    // Fully paid online: records the sale (₱0 collected) and opens the receipt pop-up in one click.
    async function printPrepaidReceipt() {
        if (!currentOrder) return;
        const btn = document.getElementById('printPrepaidBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spin"></span> <span>Preparing Receipt...</span>';

        try {
            const res = await fetch(`${ORDERS_URL}/${currentOrder.id}/settle-prepaid`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, Accept: 'application/json' },
            });
            const data = await res.json();

            if (!res.ok) {
                showToast(data.message || 'Failed to prepare the receipt.', 'error');
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-print"></i> Print Receipt';
                return;
            }

            showToast(data.message, 'success');
            renderPaymentSuccess(data.receipt_url);
            openReceiptModal(data.receipt_url);
        } catch (e) {
            showToast('Failed to prepare the receipt.', 'error');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-print"></i> Print Receipt';
        }
    }

    function handlePrimaryAction() {
        if (document.getElementById('payCash').checked) {
            confirmPayment();
        } else {
            generateGcashQr();
        }
    }

    function specialDiscountBlocksPayment(discount) {
        return !!(discount && discount.is_special && !(specialDiscountState && specialDiscountState.status === 'approved'));
    }

    async function generateGcashQr() {
        const discount = currentDiscount();
        if (specialDiscountBlocksPayment(discount)) {
            showToast('This special discount must be approved by an admin before you can complete payment.', 'error');
            return;
        }

        const btn = document.getElementById('primaryActionBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spin"></span> <span>Starting GCash Payment...</span>';

        const payload = {
            discount_id: discount ? discount.id : null,
        };

        try {
            const res = await fetch(`${ORDERS_URL}/${currentOrder.id}/gcash-intent`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, Accept: 'application/json' },
                body: JSON.stringify(payload),
            });
            const data = await res.json();

            if (!res.ok) {
                showToast(data.message || 'Failed to start GCash payment.', 'error');
                resetPrimaryButton();
                return;
            }

            currentGcashIntentId = data.intent_id;
            await showGcashQr(data.checkout_url, data.next_action_type);
            startGcashPolling();
        } catch (e) {
            showToast('Failed to start GCash payment.', 'error');
            resetPrimaryButton();
        }
    }

    function resetPrimaryButton() {
        const btn = document.getElementById('primaryActionBtn');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-qrcode"></i> <span id="primaryActionLabel">Generate GCash QR Code</span>';
    }

    async function showGcashQr(url, nextActionType) {
        document.getElementById('mainActionButtons').style.display = 'none';
        document.getElementById('discountSelect').disabled = true;
        document.querySelectorAll('input[name="paymentMethod"]').forEach(el => el.disabled = true);

        const box = document.getElementById('gcashQrBox');
        box.style.display = 'block';
        setGcashStatus('Waiting for customer to scan and pay…', false);
        document.getElementById('gcashQrActions').innerHTML = `
            <button type="button" class="btn btn-outline btn-block" onclick="cancelGcashIntent()">
                <i class="fas fa-xmark"></i> Cancel GCash Payment
            </button>
        `;

        const canvas = document.getElementById('gcashQrCanvas');
        const img = document.getElementById('gcashQrImage');

        if (nextActionType === 'qr_image') {
            // PayMongo (e.g. QR Ph) already handed back a rendered QR image —
            // just display it, no client-side rendering needed.
            canvas.style.display = 'none';
            img.style.display = 'block';
            img.src = url;
        } else {
            // Redirect-based methods (e.g. GCash) hand back a URL the
            // customer's own device would navigate to — we render that
            // URL as our own QR code for a *different* device to scan.
            img.style.display = 'none';
            canvas.style.display = 'block';
            try {
                await QRCode.toCanvas(canvas, url, { width: 220, margin: 1 });
            } catch (e) {
                console.error('QR render failed', e);
            }
        }
    }

    function setGcashStatus(message, isError) {
        const el = document.getElementById('gcashQrStatus');
        el.classList.toggle('is-error', !!isError);
        el.innerHTML = isError
            ? `<i class="fas fa-triangle-exclamation"></i> ${message}`
            : `<span class="spin dark"></span> ${message}`;
    }

    function startGcashPolling() {
        stopGcashPolling();
        gcashPollTimer = setInterval(checkGcashStatus, 3000);
    }

    function stopGcashPolling() {
        if (gcashPollTimer) {
            clearInterval(gcashPollTimer);
            gcashPollTimer = null;
        }
    }

    async function checkGcashStatus() {
        if (!currentGcashIntentId) return;
        try {
            const res = await fetch(`${GCASH_INTENTS_BASE_URL}/${currentGcashIntentId}/status`, {
                headers: { Accept: 'application/json' },
            });
            const data = await res.json();

            if (data.status === 'paid') {
                stopGcashPolling();
                showToast('GCash payment received!', 'success');
                renderPaymentSuccess(data.receipt_url);
            } else if (data.status === 'expired') {
                stopGcashPolling();
                setGcashStatus('This QR code expired after 30 minutes.', true);
                showGenerateNewQrButton();
            } else if (data.status === 'failed' || data.status === 'cancelled') {
                stopGcashPolling();
                setGcashStatus('Payment was not completed.', true);
                showToast('GCash payment was not completed.', 'error');
            }
            // status === 'pending' → keep polling silently.
        } catch (e) {
            // Transient network hiccup — next tick will retry.
        }
    }

    function showGenerateNewQrButton() {
        document.getElementById('gcashQrActions').innerHTML = `
            <button type="button" class="btn btn-primary btn-block" onclick="regenerateGcashQr()">
                <i class="fas fa-qrcode"></i> Generate New QR
            </button>
            <button type="button" class="btn btn-outline btn-block" onclick="cancelGcashIntent()">
                <i class="fas fa-xmark"></i> Cancel GCash Payment
            </button>
        `;
    }

    async function regenerateGcashQr() {
        currentGcashIntentId = null;
        await generateGcashQr();
    }

    async function cancelGcashIntent() {
        stopGcashPolling();
        const intentId = currentGcashIntentId;
        currentGcashIntentId = null;

        if (intentId) {
            try {
                await fetch(`${GCASH_INTENTS_BASE_URL}/${intentId}/cancel`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, Accept: 'application/json' },
                });
            } catch (e) {
                // Nothing to do — the intent will simply age out unused.
            }
        }

        document.getElementById('gcashQrBox').style.display = 'none';
        document.getElementById('mainActionButtons').style.display = 'flex';
        document.getElementById('discountSelect').disabled = false;
        document.querySelectorAll('input[name="paymentMethod"]').forEach(el => el.disabled = false);
        resetPrimaryButton();
        recomputeTotals();
    }

    /* ── Receipt pop-up ── the receipt page loads inside the billing page (pop-up mode) and is
       printed from there, so printing never opens another tab. */
    // kind: 'receipt' (after paying) or 'bill' (before paying) — same pop-up, different labels
    let slipKind = 'receipt';

    function openReceiptModal(receiptUrl, kind = 'receipt') {
        const frame = document.getElementById('receiptFrame');
        const url = new URL(receiptUrl, window.location.origin);
        url.searchParams.set('embed', '1');

        slipKind = kind;
        const label = kind === 'bill' ? 'Bill' : 'Receipt';
        document.getElementById('receiptModalTitle').innerHTML = `<i class="fas fa-${kind === 'bill' ? 'file-invoice' : 'receipt'}"></i> ${label}`;
        document.getElementById('receiptPrintBtn').innerHTML = `<i class="fas fa-print"></i> Print ${label}`;
        document.getElementById('receiptLoading').innerHTML = `<span class="spin dark"></span> Loading ${label.toLowerCase()}...`;

        document.getElementById('receiptLoading').style.display = 'flex';
        frame.style.height = '';   // back to the starting height while the next receipt loads
        frame.contentDocument?.getElementById('receiptFit')?.remove();
        document.getElementById('receiptPrintBtn').disabled = true;
        document.getElementById('receiptPdfBtn').disabled = true;
        frame.onload = () => {
            if (frame.src === 'about:blank') return;
            fitReceiptFrame();
            document.getElementById('receiptLoading').style.display = 'none';
            document.getElementById('receiptPrintBtn').disabled = false;
            document.getElementById('receiptPdfBtn').disabled = false;
        };
        frame.src = url.toString();
        document.getElementById('receiptModal').classList.add('open');
    }

    /**
     * Makes the whole receipt visible without scrolling: the frame takes the receipt's own height,
     * and a receipt taller than the space left on screen (many items, small screen) is shrunk to
     * fit. The shrink is screen-only, so the printout keeps its normal size.
     */
    const RECEIPT_MIN_SCALE = 0.6;   // smaller than this gets hard to read; a longer receipt scrolls instead

    function fitReceiptFrame() {
        const frame = document.getElementById('receiptFrame');
        const doc = frame.contentDocument;
        if (!doc || !doc.body) return;

        const body = document.querySelector('#receiptModal .receipt-modal-body');
        const box = document.querySelector('#receiptModal .receipt-modal-box');
        body.style.overflowY = 'hidden';
        doc.getElementById('receiptFit')?.remove();

        // The receipt's height at a given size (measured, since text doesn't shrink exactly in proportion)
        const heightAt = scale => {
            doc.getElementById('receiptFit')?.remove();
            if (scale < 1) {
                const style = doc.createElement('style');
                style.id = 'receiptFit';
                style.textContent = `@media screen { html { zoom: ${scale}; } }`;
                doc.head.appendChild(style);
            }
            frame.style.height = '0px';
            return doc.documentElement.scrollHeight;
        };

        let height = heightAt(1);
        const chrome = box.offsetHeight - frame.offsetHeight;   // header + buttons around the frame
        const room = window.innerHeight - 32 - chrome;           // 1rem margin above and below

        let scale = 1;
        for (let i = 0; i < 4 && height > room && scale > RECEIPT_MIN_SCALE; i++) {
            scale = Math.max(RECEIPT_MIN_SCALE, scale * room / height);
            height = heightAt(scale);
        }

        frame.style.height = height + 'px';
        if (height > room) body.style.overflowY = 'auto';   // very long order: scroll rather than unreadable
        body.style.maxHeight = room + 'px';
    }

    window.addEventListener('resize', () => {
        if (document.getElementById('receiptModal').classList.contains('open')) fitReceiptFrame();
    });

    function closeReceiptModal() {
        document.getElementById('receiptModal').classList.remove('open');
        document.getElementById('receiptFrame').src = 'about:blank';
    }

    // Prints the receipt straight to the thermal printer over USB (public/js/thermal-printer.js):
    // no print dialog. The first time, the browser asks the cashier to pick the printer once.
    async function printReceiptFrame() {
        const btn = document.getElementById('receiptPrintBtn');
        const original = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spin"></span> Printing...';
        try {
            await ThermalPrinter.printReceipt(document.getElementById('receiptFrame').contentWindow);
            showToast((slipKind === 'bill' ? 'Bill' : 'Receipt') + ' sent to the printer.', 'success');
        } catch (err) {
            const message = err.name === 'NotFoundError'
                ? `No printer was chosen. Click Print ${slipKind === 'bill' ? 'Bill' : 'Receipt'} again and pick the thermal printer in the box that appears.`
                : err.name === 'PrinterBusyError'
                    ? err.message
                    : 'Could not print: ' + err.message;
            showToast(message, 'error');
        } finally {
            btn.disabled = false;
            btn.innerHTML = original;
        }
    }

    // "Save as PDF" uses the browser's print dialog with "Save as PDF" picked as the printer;
    // only the receipt (the pop-up's page) is printed, in the 58mm thermal layout.
    function saveReceiptPdf() {
        const frame = document.getElementById('receiptFrame');
        frame.contentWindow.focus();
        frame.contentWindow.print();
    }

    document.getElementById('receiptModal').addEventListener('click', e => {
        if (e.target.id === 'receiptModal') closeReceiptModal();
    });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && document.getElementById('receiptModal').classList.contains('open')) closeReceiptModal();
    });

    /* ── Print Bill ── the bill for the table before paying, with the discount picked right now */
    const BILL_URL_BASE = @json(url('/cashier/orders'));

    function setPrintBillVisible(show) {
        document.getElementById('printBillBtn').style.display = show ? '' : 'none';
    }

    function openBillModal() {
        if (!currentOrder) return;
        const discount = currentDiscount();
        const url = new URL(`${BILL_URL_BASE}/${currentOrder.id}/bill`, window.location.origin);
        if (discount) url.searchParams.set('discount_id', discount.id);
        openReceiptModal(url.toString(), 'bill');
    }

    function renderPaymentSuccess(receiptUrl) {
        document.getElementById('billingPanel').innerHTML = `
            <div class="receipt-success">
                <i class="fas fa-circle-check"></i>
                <h3>Payment Completed</h3>
                <p>Order #${currentOrder.order_number} has been marked as paid.</p>
                <div class="action-buttons">
                    <button type="button" class="btn btn-primary btn-block" onclick="openReceiptModal('${receiptUrl}')"><i class="fas fa-print"></i> Print Receipt</button>
                    <button type="button" class="btn btn-outline btn-block" onclick="cancelBilling()"><i class="fas fa-plus"></i> New Transaction</button>
                </div>
            </div>
        `;
        document.getElementById('orderDetailBox').style.display = 'none';
        document.getElementById('emptyLeft').style.display = 'block';
        currentOrder = null;
        setPrintBillVisible(false);
    }

    /* ── Keep the board live without a manual page refresh ──
       Re-runs the search (so orders that just became Ready/unavailable
       show up) and, if an order is open, re-checks whether its readiness
       has changed — e.g. the kitchen just marked it Ready — and only then
       re-renders the panel, so it doesn't stomp on a discount/amount the
       cashier is mid-typing. */
    async function pollOrderBoard() {
        searchOrders();
        if (currentOrder && !currentGcashIntentId) {
            await refreshCurrentOrderStatus();
        }
    }

    async function refreshCurrentOrderStatus() {
        try {
            const res = await fetch(`${ORDERS_URL}/${currentOrder.id}`, { headers: { Accept: 'application/json' } });
            if (!res.ok) {
                showToast('This order is no longer available for billing.', 'info');
                cancelBilling();
                return;
            }
            const data = await res.json();
            const changed = data.order.is_awaiting_payment !== currentOrder.is_awaiting_payment
                || data.order.status_label !== currentOrder.status_label;
            currentOrder = data.order;
            if (changed) {
                renderOrderDetail(currentOrder);
                renderBillingPanel(currentOrder);
            }
        } catch (e) {
            // Transient network hiccup — the next tick will retry.
        }
    }

    function startOrderBoardPolling() {
        stopOrderBoardPolling();
        orderBoardPollTimer = setInterval(pollOrderBoard, 8000);
    }

    function stopOrderBoardPolling() {
        if (orderBoardPollTimer) {
            clearInterval(orderBoardPollTimer);
            orderBoardPollTimer = null;
        }
    }

    /* ── Initial load ── */
    (async function init() {
        if (PRESELECT_Q) document.getElementById('searchInput').value = PRESELECT_Q;
        await searchOrders();
        if (PRESELECT_ORDER) selectOrder(PRESELECT_ORDER);
        startOrderBoardPolling();
    })();
</script>
@endsection
