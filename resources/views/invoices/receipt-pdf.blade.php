{{--
    resources/views/invoices/receipt-pdf.blade.php
    Rendered by DomPDF — uses inline styles only (no Tailwind CDN)
--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Receipt {{ $invoice->invoice_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            color: #1e293b;
            background: #ffffff;
            padding: 30px 35px;
        }
        /* ── Header ── */
        .header { display: table; width: 100%; margin-bottom: 28px; }
        .header-left  { display: table-cell; vertical-align: top; width: 60%; }
        .header-right { display: table-cell; vertical-align: top; text-align: right; }
        .shop-name { font-size: 20px; font-weight: 700; color: #ea580c; }
        .shop-meta { font-size: 10px; color: #64748b; margin-top: 3px; line-height: 1.6; }
        .invoice-badge {
            background: #ea580c; color: white;
            font-size: 10px; font-weight: 700; letter-spacing: 1px;
            padding: 4px 10px; border-radius: 4px; display: inline-block; margin-bottom: 6px;
        }
        .invoice-number { font-size: 18px; font-weight: 700; color: #1e293b; }
        .invoice-meta   { font-size: 10px; color: #64748b; margin-top: 4px; line-height: 1.7; }
        /* ── Divider ── */
        hr { border: none; border-top: 2px solid #f1f5f9; margin: 16px 0; }
        hr.thick { border-top: 2px solid #ea580c; }
        /* ── Customer & Vehicle row ── */
        .two-col { display: table; width: 100%; margin-bottom: 20px; }
        .two-col-left  { display: table-cell; width: 55%; vertical-align: top; }
        .two-col-right { display: table-cell; width: 45%; vertical-align: top; padding-left: 20px; }
        .section-label { font-size: 9px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; }
        .section-value { font-size: 11px; color: #1e293b; line-height: 1.7; }
        .plate-badge {
            display: inline-block;
            background: #fef9c3; border: 1px solid #fde047;
            font-size: 10px; font-weight: 700; font-family: monospace;
            padding: 2px 8px; border-radius: 3px; margin-top: 3px;
        }
        /* ── Items Table ── */
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .items-table thead tr { background: #f8fafc; }
        .items-table thead th {
            text-align: left; padding: 8px 10px;
            font-size: 9px; font-weight: 700; color: #64748b;
            text-transform: uppercase; letter-spacing: 0.5px;
            border-bottom: 1px solid #e2e8f0;
        }
        .items-table thead th.right { text-align: right; }
        .items-table tbody td {
            padding: 8px 10px; font-size: 10.5px; color: #334155;
            border-bottom: 1px solid #f1f5f9; vertical-align: top;
        }
        .items-table tbody td.right { text-align: right; }
        .item-name { font-weight: 600; }
        .item-desc { font-size: 9px; color: #94a3b8; margin-top: 2px; }
        .section-header-row td {
            background: #f1f5f9; font-size: 9px; font-weight: 700;
            color: #475569; text-transform: uppercase; letter-spacing: 0.5px;
            padding: 5px 10px; border-bottom: 1px solid #e2e8f0;
        }
        /* ── Totals ── */
        .totals-table { width: 100%; border-collapse: collapse; margin-top: 4px; }
        .totals-table td { padding: 5px 10px; font-size: 10.5px; }
        .totals-table tr.subtotal td { color: #64748b; }
        .totals-table tr.discount td { color: #dc2626; }
        .totals-table tr.total-row td {
            background: #fff7ed; border-top: 2px solid #ea580c;
            font-size: 14px; font-weight: 700; color: #ea580c; padding: 10px 10px;
        }
        .text-right { text-align: right; }
        /* ── Payment ── */
        .payment-box {
            border: 1px solid #e2e8f0; border-radius: 6px;
            padding: 12px 14px; margin-top: 16px;
            display: table; width: 100%;
        }
        .payment-left  { display: table-cell; vertical-align: middle; }
        .payment-right { display: table-cell; vertical-align: middle; text-align: right; }
        .paid-badge {
            background: #dcfce7; color: #166534;
            font-size: 10px; font-weight: 700;
            padding: 4px 12px; border-radius: 12px; display: inline-block;
        }
        .unpaid-badge {
            background: #fef9c3; color: #854d0e;
            font-size: 10px; font-weight: 700;
            padding: 4px 12px; border-radius: 12px; display: inline-block;
        }
        /* ── Footer ── */
        .footer { margin-top: 28px; border-top: 1px solid #f1f5f9; padding-top: 14px; text-align: center; }
        .footer p { font-size: 9.5px; color: #94a3b8; line-height: 1.8; }
        .footer .thank-you { font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
        .watermark { color: #e2e8f0; font-size: 9px; margin-top: 8px; }
    </style>
</head>
<body>

{{-- ═══════════════════════════════════════════
     HEADER: Shop info + Invoice number
═══════════════════════════════════════════ --}}
<div class="header">
    <div class="header-left">
        <div class="shop-name">{{ $invoice->shop->name }}</div>
        <div class="shop-meta">
            {{ $invoice->shop->address }}, {{ $invoice->shop->city }}<br>
            📞 {{ $invoice->shop->phone }}
            @if($invoice->shop->email) · ✉️ {{ $invoice->shop->email }} @endif
            @if($invoice->shop->tax_id) <br>TIN: {{ $invoice->shop->tax_id }} @endif
        </div>
    </div>
    <div class="header-right">
        <div class="invoice-badge">OFFICIAL RECEIPT</div>
        <div class="invoice-number">{{ $invoice->invoice_number }}</div>
        <div class="invoice-meta">
            Issued: {{ $invoice->issued_at?->format('F d, Y') ?? now()->format('F d, Y') }}<br>
            @if($invoice->due_at) Due: {{ $invoice->due_at->format('F d, Y') }}<br> @endif
            @if($invoice->booking) Booking: {{ $invoice->booking->booking_number }} @endif
        </div>
    </div>
</div>

<hr class="thick">

{{-- ═══════════════════════════════════════════
     CUSTOMER + VEHICLE INFO
═══════════════════════════════════════════ --}}
<div class="two-col">
    <div class="two-col-left">
        <div class="section-label">Billed To</div>
        <div class="section-value">
            <strong>{{ $invoice->customer->name }}</strong><br>
            {{ $invoice->customer->phone }}
            @if($invoice->customer->email)<br>{{ $invoice->customer->email }}@endif
            @if($invoice->customer->address)<br>{{ $invoice->customer->address }}@endif
        </div>
    </div>
    <div class="two-col-right">
        <div class="section-label">Vehicle</div>
        <div class="section-value">
            @if($invoice->customer->vehicleLabel())
                <strong>{{ $invoice->customer->vehicleLabel() }}</strong><br>
                {{ ucfirst($invoice->customer->vehicle_type ?? '') }}
                @if($invoice->customer->vehicle_plate)
                    <br><span class="plate-badge">{{ $invoice->customer->vehicle_plate }}</span>
                @endif
            @else
                —
            @endif
        </div>
    </div>
</div>

<hr>

{{-- ═══════════════════════════════════════════
     LINE ITEMS — grouped by type
═══════════════════════════════════════════ --}}
@php
    $grouped = $invoice->items->groupBy('type');
    $typeConfig = [
        'service'   => ['label' => '⚙️  SERVICES'],
        'labor'     => ['label' => '🔧  LABOR'],
        'equipment' => ['label' => '🛠️  EQUIPMENT & TOOLS'],
        'part'      => ['label' => '📦  PARTS & MATERIALS'],
        'discount'  => ['label' => '🏷️  DISCOUNTS'],
    ];
@endphp

<table class="items-table">
    <thead>
        <tr>
            <th style="width:50%">Description</th>
            <th class="right" style="width:15%">Qty</th>
            <th class="right" style="width:17%">Unit Price</th>
            <th class="right" style="width:18%">Amount</th>
        </tr>
    </thead>
    <tbody>
        @foreach($typeConfig as $type => $cfg)
            @if(isset($grouped[$type]) && $grouped[$type]->count())
            <tr class="section-header-row">
                <td colspan="4">{{ $cfg['label'] }}</td>
            </tr>
            @foreach($grouped[$type] as $item)
            <tr>
                <td>
                    <div class="item-name">{{ $item->name }}</div>
                    @if($item->description) <div class="item-desc">{{ $item->description }}</div> @endif
                </td>
                <td class="right">{{ $item->quantity }}</td>
                <td class="right">₱{{ number_format($item->unit_price, 2) }}</td>
                <td class="right">
                    @if($type === 'discount')
                        <span style="color:#dc2626">-₱{{ number_format($item->total_price, 2) }}</span>
                    @else
                        ₱{{ number_format($item->total_price, 2) }}
                    @endif
                </td>
            </tr>
            @endforeach
            @endif
        @endforeach
    </tbody>
</table>

{{-- ═══════════════════════════════════════════
     TOTALS BREAKDOWN
═══════════════════════════════════════════ --}}
<table class="totals-table">
    @if($invoice->subtotal_services > 0)
    <tr class="subtotal"><td>Services Subtotal</td><td class="text-right">₱{{ number_format($invoice->subtotal_services, 2) }}</td></tr>
    @endif
    @if($invoice->subtotal_labor > 0)
    <tr class="subtotal"><td>Labor Subtotal</td><td class="text-right">₱{{ number_format($invoice->subtotal_labor, 2) }}</td></tr>
    @endif
    @if($invoice->subtotal_equipment > 0)
    <tr class="subtotal"><td>Equipment & Tools Subtotal</td><td class="text-right">₱{{ number_format($invoice->subtotal_equipment, 2) }}</td></tr>
    @endif
    @if($invoice->subtotal_parts > 0)
    <tr class="subtotal"><td>Parts & Materials Subtotal</td><td class="text-right">₱{{ number_format($invoice->subtotal_parts, 2) }}</td></tr>
    @endif
    @if($invoice->home_service_fee > 0)
    <tr class="subtotal"><td>🏠 Home Service Fee</td><td class="text-right">₱{{ number_format($invoice->home_service_fee, 2) }}</td></tr>
    @endif
    @if($invoice->discount_amount > 0)
    <tr class="discount"><td>Discount {{ $invoice->discount_reason ? "— {$invoice->discount_reason}" : '' }}</td>
        <td class="text-right">-₱{{ number_format($invoice->discount_amount, 2) }}</td></tr>
    @endif
    <tr class="subtotal">
        <td>VAT ({{ number_format($invoice->tax_rate, 0) }}%)</td>
        <td class="text-right">₱{{ number_format($invoice->tax_amount, 2) }}</td>
    </tr>
    <tr class="total-row">
        <td>TOTAL AMOUNT DUE</td>
        <td class="text-right">₱{{ number_format($invoice->total_amount, 2) }}</td>
    </tr>
</table>

{{-- ═══════════════════════════════════════════
     PAYMENT STATUS
═══════════════════════════════════════════ --}}
<div class="payment-box">
    <div class="payment-left">
        <span style="font-size:10px;color:#64748b;">Payment Status</span>
        @if($invoice->payment_method)
            <span style="font-size:10px;color:#64748b;margin-left:8px;">via {{ ucfirst($invoice->payment_method) }}</span>
        @endif
    </div>
    <div class="payment-right">
        @if($invoice->status === 'paid')
            <span class="paid-badge">✓ PAID — {{ $invoice->paid_at?->format('M d, Y') }}</span>
        @else
            <span class="unpaid-badge">⏳ PAYMENT DUE</span>
        @endif
    </div>
</div>

@if($invoice->notes)
<div style="margin-top:14px;padding:10px 14px;background:#f8fafc;border-radius:6px;font-size:10px;color:#475569;">
    <strong>Notes:</strong> {{ $invoice->notes }}
</div>
@endif

{{-- ═══════════════════════════════════════════
     FOOTER
═══════════════════════════════════════════ --}}
<div class="footer">
    <p class="thank-you">Thank you for your business!</p>
    <p>
        {{ $invoice->shop->name }} · {{ $invoice->shop->address }}, {{ $invoice->shop->city }}<br>
        This receipt serves as proof of service and payment. Please keep for your records.
    </p>
    <p class="watermark">Generated by VulcanizingPro SaaS · {{ now()->format('Y-m-d H:i') }}</p>
</div>

</body>
</html>
