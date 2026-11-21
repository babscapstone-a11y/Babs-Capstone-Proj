<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bill #{{ $order->order_number }} – BAB'S RESTO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous">

    {{-- Same paper and 58mm thermal layout as the receipt --}}
    @include('cashier.partials.slip-styles')
    <style>
        .r-doc-title { font-weight: 800; font-size: .95rem; letter-spacing: .12em; margin-top: .55rem; }
        html.thermal-print .r-doc-title { font-size: 11pt; font-weight: 700; color: #000; margin-top: 1.5mm; }
    </style>
</head>
<body class="{{ request()->boolean('embed') ? 'embedded' : '' }}">

    {{--
        The bill (statement of account) handed to the table BEFORE paying: the same layout as the
        receipt, but with no receipt/transaction number and no payment lines, since nothing has been
        paid yet. Totals follow the discount currently picked on the billing screen.
    --}}
    <div class="receipt-wrap">
        <div class="receipt-actions">
            <button type="button" class="btn btn-primary" onclick="window.print()"><i class="fas fa-print"></i> Print Bill</button>
            <button type="button" class="btn btn-outline" onclick="window.print()"><i class="fas fa-file-pdf"></i> Save as PDF</button>
        </div>

        <div class="receipt-paper">
            <div class="r-center">
                <div class="r-logo">BR</div>
                <div class="r-name">BAB'S RESTO</div>
                <div class="r-sub">Aguirre Subd, Purok Roamsciville, Agan Rd., Brgy. Sta. Cruz, Koronadal, Philippines, 9506</div>
                <div class="r-sub">Tel: 0910 741 2539</div>
                <div class="r-doc-title">BILL</div>
            </div>

            <hr class="r-divider">

            <div class="r-row"><span class="label">Order No.</span><span class="value">#{{ $order->order_number }}</span></div>
            <div class="r-row"><span class="label">Date &amp; Time</span><span class="value">{{ now()->format('M d, Y h:i A') }}</span></div>
            <div class="r-row"><span class="label">Cashier</span><span class="value">{{ auth()->user()?->staff?->full_name ?? auth()->user()?->email ?? '—' }}</span></div>
            @if($order->walkInOrder)
                <div class="r-row"><span class="label">Food Server</span><span class="value">{{ $order->walkInOrder->placedBy?->name ?? '—' }}</span></div>
            @else
                <div class="r-row"><span class="label">Customer</span><span class="value">{{ $order->customer_name }}</span></div>
            @endif
            <div class="r-row"><span class="label">Order Type</span>
                <span class="value">
                    {{ $order->order_type_label }}
                    @if($order->walkInOrder?->table_number) · Table {{ $order->walkInOrder->table_number }} @endif
                </span>
            </div>

            <hr class="r-divider">

            <div class="r-items">
                @foreach($order->details as $item)
                    <div class="item-line">
                        <div>
                            <div class="item-name">{{ $item->item_name }}</div>
                            <div class="item-qty-price">{{ $item->quantity }} × ₱{{ number_format($item->price, 2) }}</div>
                        </div>
                        <div>₱{{ number_format($item->subtotal, 2) }}</div>
                    </div>
                @endforeach
            </div>

            <hr class="r-divider">

            <div class="r-summary">
                <div class="r-row"><span class="label">Subtotal</span><span class="value">₱{{ number_format($invoice->subtotal, 2) }}</span></div>
                @if($invoice->isVatExempt())
                    {{-- Senior Citizen / PWD: VAT is removed before the discount --}}
                    <div class="r-row">
                        <span class="label">Less VAT ({{ \App\Models\Invoice::VAT_RATE * 100 }}%)</span>
                        <span class="value neg">- ₱{{ number_format($invoice->vat_exemption, 2) }}</span>
                    </div>
                @endif
                @if($invoice->discount_amount > 0)
                    <div class="r-row">
                        <span class="label">Discount{{ $invoice->discount ? ' (' . $invoice->discount->discount_name . ')' : '' }}</span>
                        <span class="value neg">- ₱{{ number_format($invoice->discount_amount, 2) }}</span>
                    </div>
                @endif
                <div class="r-row grand"><span class="label">Grand Total</span><span class="value">₱{{ number_format($invoice->final_total, 2) }}</span></div>
                {{-- Prices already include 12% VAT; this shows the split (none on a Senior/PWD sale) --}}
                @if($invoice->isVatExempt())
                    <div class="r-row vat"><span class="label">VAT-Exempt Sales</span><span class="value">₱{{ number_format($invoice->vat_exempt_sales, 2) }}</span></div>
                @else
                    <div class="r-row vat"><span class="label">VATable Sales</span><span class="value">₱{{ number_format($invoice->vatable_sales, 2) }}</span></div>
                @endif
                <div class="r-row vat"><span class="label">VAT ({{ \App\Models\Invoice::VAT_RATE * 100 }}%)</span><span class="value">₱{{ number_format($invoice->vat_amount, 2) }}</span></div>
                @if($paidOnline > 0)
                    <div class="r-row"><span class="label">Paid Online (GCash)</span><span class="value">₱{{ number_format($paidOnline, 2) }}</span></div>
                    <div class="r-row grand"><span class="label">Balance Due</span><span class="value">₱{{ number_format($balanceDue, 2) }}</span></div>
                @endif
            </div>

            <div class="r-footer">Please pay at the counter. Thank you!</div>
            <div class="r-footer-sub">This is not an official receipt.</div>
        </div>
    </div>

    @include('cashier.partials.slip-scripts')

</body>
</html>
