<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Receipt {{ $payment->receipt_number }} – BAB'S RESTO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" crossorigin="anonymous">

    @include('cashier.partials.slip-styles')
</head>
<body class="{{ request()->boolean('embed') ? 'embedded' : '' }}">

    <div class="receipt-wrap">
        <div class="receipt-actions">
            <button type="button" class="btn btn-primary" onclick="window.print()"><i class="fas fa-print"></i> Print Receipt</button>
            <button type="button" class="btn btn-outline" onclick="window.print()"><i class="fas fa-file-pdf"></i> Save as PDF</button>
        </div>

        <div class="receipt-paper">
            <div class="r-center">
                <div class="r-logo">BR</div>
                <div class="r-name">BAB'S RESTO</div>
                <div class="r-sub">Aguirre Subd, Purok Roamsciville, Agan Rd., Brgy. Sta. Cruz, Koronadal, Philippines, 9506</div>
                <div class="r-sub">Tel: 0910 741 2539</div>
            </div>

            <hr class="r-divider">

            <div class="r-row"><span class="label">Receipt No.</span><span class="value">{{ $payment->receipt_number }}</span></div>
            <div class="r-row"><span class="label">Trans. No.</span><span class="value">{{ $payment->transaction_number }}</span></div>
            <div class="r-row"><span class="label">Order No.</span><span class="value">#{{ $payment->order?->order_number }}</span></div>
            <div class="r-row"><span class="label">Date &amp; Time</span><span class="value">{{ $payment->payment_date?->format('M d, Y h:i A') }}</span></div>
            <div class="r-row"><span class="label">Cashier</span><span class="value">{{ $payment->cashier?->staff?->full_name ?? $payment->cashier?->email ?? '—' }}</span></div>
            <div class="r-row"><span class="label">Customer</span><span class="value">{{ $payment->order?->customer_name ?? 'Walk-in' }}</span></div>
            <div class="r-row"><span class="label">Order Type</span>
                <span class="value">
                    {{ $payment->order?->order_type_label }}
                    @if($payment->order?->walkInOrder?->table_number) · Table {{ $payment->order->walkInOrder->table_number }} @endif
                </span>
            </div>

            <hr class="r-divider">

            <div class="r-items">
                @foreach($payment->order?->details ?? [] as $item)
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
                <div class="r-row"><span class="label">Subtotal</span><span class="value">₱{{ number_format($payment->invoice->subtotal, 2) }}</span></div>
                @if($payment->invoice->isVatExempt())
                    {{-- Senior Citizen / PWD: VAT is removed before the discount --}}
                    <div class="r-row">
                        <span class="label">Less VAT ({{ \App\Models\Invoice::VAT_RATE * 100 }}%)</span>
                        <span class="value neg">- ₱{{ number_format($payment->invoice->vat_exemption, 2) }}</span>
                    </div>
                @endif
                @if($payment->invoice->discount_amount > 0)
                    <div class="r-row">
                        <span class="label">Discount{{ $payment->invoice->discount ? ' (' . $payment->invoice->discount->discount_name . ')' : '' }}</span>
                        <span class="value neg">- ₱{{ number_format($payment->invoice->discount_amount, 2) }}</span>
                    </div>
                @endif
                @if($payment->invoice->service_charge > 0)
                    <div class="r-row"><span class="label">Service Charge</span><span class="value">₱{{ number_format($payment->invoice->service_charge, 2) }}</span></div>
                @endif
                <div class="r-row grand"><span class="label">Grand Total</span><span class="value">₱{{ number_format($payment->invoice->final_total, 2) }}</span></div>
                {{-- Prices already include 12% VAT; this shows the split (none on a Senior/PWD sale) --}}
                @if($payment->invoice->isVatExempt())
                    <div class="r-row vat"><span class="label">VAT-Exempt Sales</span><span class="value">₱{{ number_format($payment->invoice->vat_exempt_sales, 2) }}</span></div>
                @else
                    <div class="r-row vat"><span class="label">VATable Sales</span><span class="value">₱{{ number_format($payment->invoice->vatable_sales, 2) }}</span></div>
                @endif
                <div class="r-row vat"><span class="label">VAT ({{ \App\Models\Invoice::VAT_RATE * 100 }}%)</span><span class="value">₱{{ number_format($payment->invoice->vat_amount, 2) }}</span></div>
                @php $paidOnline = $payment->order?->amountPaidOnline() ?? 0; @endphp
                @if($paidOnline > 0)
                    <div class="r-row"><span class="label">Paid Online (GCash)</span><span class="value">₱{{ number_format($paidOnline, 2) }}</span></div>
                @endif
                @if($paidOnline > 0 && (float) $payment->amount_paid <= 0)
                    {{-- Fully paid online: nothing was collected at the counter --}}
                    <div class="r-row"><span class="label">Balance Due</span><span class="value">₱0.00</span></div>
                @else
                    <div class="r-row"><span class="label">Amount Received</span><span class="value">₱{{ number_format($payment->amount_received, 2) }}</span></div>
                    <div class="r-row"><span class="label">Change</span><span class="value">₱{{ number_format($payment->change_amount, 2) }}</span></div>
                @endif
                <div class="r-row"><span class="label">Payment Method</span><span class="value">{{ $payment->modeOfPayment?->method_name }}</span></div>
            </div>

            <div class="r-footer">Thank you for dining with BAB'S RESTO!</div>
            <div class="r-footer-sub">This receipt was generated electronically.</div>
        </div>
    </div>

    @include('cashier.partials.slip-scripts')

</body>
</html>
