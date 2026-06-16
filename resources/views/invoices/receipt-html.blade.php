{{-- resources/views/invoices/receipt-html.blade.php --}}
{{-- Standalone printable HTML receipt — no Blade layout --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt {{ $invoice->invoice_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: white; }
        }
    </style>
</head>
<body class="bg-gray-100 py-8">

{{-- Print / Download bar --}}
<div class="no-print max-w-2xl mx-auto mb-4 flex items-center justify-between px-4">
    <div class="text-sm text-gray-500">Receipt preview</div>
    <div class="flex gap-2">
        <button onclick="window.print()" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg text-sm font-medium">
            🖨️ Print
        </button>
        <a href="{{ route('invoices.pdf', $invoice) }}" class="bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded-lg text-sm font-medium">
            ⬇️ Download PDF
        </a>
        <a href="{{ route('invoices.show', $invoice) }}" class="border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium">
            ← Back
        </a>
    </div>
</div>

{{-- Receipt Paper --}}
<div class="max-w-2xl mx-auto bg-white shadow-xl rounded-xl overflow-hidden">

    {{-- Orange header bar --}}
    <div class="bg-orange-500 px-8 py-6">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-white text-2xl font-bold">{{ $invoice->shop->name }}</h1>
                <p class="text-orange-100 text-xs mt-1">{{ $invoice->shop->address }}, {{ $invoice->shop->city }}</p>
                <p class="text-orange-100 text-xs">{{ $invoice->shop->phone }}</p>
            </div>
            <div class="text-right">
                <div class="bg-white text-orange-600 text-xs font-bold px-3 py-1 rounded-full inline-block mb-2">OFFICIAL RECEIPT</div>
                <div class="text-white text-xl font-bold">{{ $invoice->invoice_number }}</div>
                <div class="text-orange-100 text-xs mt-1">{{ $invoice->issued_at?->format('F d, Y') ?? now()->format('F d, Y') }}</div>
            </div>
        </div>
    </div>

    <div class="px-8 py-6">

        {{-- Customer + Vehicle --}}
        <div class="flex gap-8 mb-6 pb-6 border-b border-gray-100">
            <div class="flex-1">
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-2">Billed To</div>
                <div class="font-semibold text-gray-800">{{ $invoice->customer->name }}</div>
                <div class="text-sm text-gray-500">{{ $invoice->customer->phone }}</div>
                @if($invoice->customer->email) <div class="text-sm text-gray-500">{{ $invoice->customer->email }}</div> @endif
            </div>
            @if($invoice->customer->vehicleLabel())
            <div class="flex-1">
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-2">Vehicle</div>
                <div class="font-semibold text-gray-800">{{ $invoice->customer->vehicleLabel() }}</div>
                @if($invoice->customer->vehicle_plate)
                <div class="inline-block bg-yellow-100 border border-yellow-300 text-yellow-800 font-mono text-xs font-bold px-2 py-0.5 rounded mt-1">
                    {{ $invoice->customer->vehicle_plate }}
                </div>
                @endif
            </div>
            @endif
            @if($invoice->booking && $invoice->booking->service_type === 'home')
            <div class="flex-1">
                <div class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-2">Service Address</div>
                <div class="text-sm text-gray-600">{{ $invoice->booking->customer_address }}</div>
            </div>
            @endif
        </div>

        {{-- Line Items --}}
        @php
            $grouped = $invoice->items->groupBy('type');
            $typeConfig = [
                'service'   => ['label' => '⚙️ Services',          'bg' => 'bg-blue-50',   'text' => 'text-blue-700'],
                'labor'     => ['label' => '🔧 Labor',              'bg' => 'bg-orange-50', 'text' => 'text-orange-700'],
                'equipment' => ['label' => '🛠️ Equipment & Tools',  'bg' => 'bg-purple-50', 'text' => 'text-purple-700'],
                'part'      => ['label' => '📦 Parts & Materials',  'bg' => 'bg-teal-50',   'text' => 'text-teal-700'],
                'discount'  => ['label' => '🏷️ Discounts',         'bg' => 'bg-red-50',    'text' => 'text-red-700'],
            ];
        @endphp

        @foreach($typeConfig as $type => $cfg)
            @if(isset($grouped[$type]) && $grouped[$type]->count())
            <div class="mb-4">
                <div class="{{ $cfg['bg'] }} {{ $cfg['text'] }} text-xs font-bold uppercase tracking-wide px-3 py-1.5 rounded-lg inline-block mb-2">
                    {{ $cfg['label'] }}
                </div>
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-xs text-gray-400 border-b border-gray-100">
                            <th class="text-left pb-1 font-medium" style="width:50%">Item</th>
                            <th class="text-right pb-1 font-medium">Qty</th>
                            <th class="text-right pb-1 font-medium">Unit</th>
                            <th class="text-right pb-1 font-medium">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($grouped[$type] as $item)
                        <tr class="border-b border-gray-50">
                            <td class="py-2">
                                <div class="font-medium text-gray-800">{{ $item->name }}</div>
                                @if($item->description) <div class="text-xs text-gray-400">{{ $item->description }}</div> @endif
                            </td>
                            <td class="py-2 text-right text-gray-600">{{ $item->quantity }}</td>
                            <td class="py-2 text-right text-gray-600">₱{{ number_format($item->unit_price, 2) }}</td>
                            <td class="py-2 text-right font-semibold {{ $type === 'discount' ? 'text-red-600' : 'text-gray-800' }}">
                                {{ $type === 'discount' ? '-' : '' }}₱{{ number_format($item->total_price, 2) }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        @endforeach

        {{-- Totals --}}
        <div class="border-t-2 border-gray-200 mt-4 pt-4">
            <div class="flex flex-col items-end space-y-2 text-sm">
                @if($invoice->subtotal_services > 0)
                <div class="flex gap-16 text-gray-500"><span>Services</span><span>₱{{ number_format($invoice->subtotal_services, 2) }}</span></div>
                @endif
                @if($invoice->subtotal_labor > 0)
                <div class="flex gap-16 text-gray-500"><span>Labor</span><span>₱{{ number_format($invoice->subtotal_labor, 2) }}</span></div>
                @endif
                @if($invoice->subtotal_equipment > 0)
                <div class="flex gap-16 text-gray-500"><span>Equipment</span><span>₱{{ number_format($invoice->subtotal_equipment, 2) }}</span></div>
                @endif
                @if($invoice->subtotal_parts > 0)
                <div class="flex gap-16 text-gray-500"><span>Parts</span><span>₱{{ number_format($invoice->subtotal_parts, 2) }}</span></div>
                @endif
                @if($invoice->home_service_fee > 0)
                <div class="flex gap-16 text-gray-500"><span>Home Service Fee</span><span>₱{{ number_format($invoice->home_service_fee, 2) }}</span></div>
                @endif
                @if($invoice->discount_amount > 0)
                <div class="flex gap-16 text-red-500"><span>Discount</span><span>-₱{{ number_format($invoice->discount_amount, 2) }}</span></div>
                @endif
                <div class="flex gap-16 text-gray-500"><span>VAT ({{ number_format($invoice->tax_rate, 0) }}%)</span><span>₱{{ number_format($invoice->tax_amount, 2) }}</span></div>
                <div class="flex gap-16 items-center mt-1 pt-3 border-t-2 border-orange-400">
                    <span class="font-bold text-gray-800 text-base">TOTAL</span>
                    <span class="font-bold text-orange-500 text-2xl">₱{{ number_format($invoice->total_amount, 2) }}</span>
                </div>
            </div>
        </div>

        {{-- Payment Status --}}
        <div class="mt-6 flex items-center justify-between bg-gray-50 rounded-xl p-4">
            <div>
                <div class="text-xs text-gray-400 mb-0.5">Payment Status</div>
                @if($invoice->payment_method)
                <div class="text-xs text-gray-500">via {{ ucfirst($invoice->payment_method) }}</div>
                @endif
            </div>
            @if($invoice->status === 'paid')
                <div class="bg-green-100 text-green-700 font-bold text-sm px-4 py-2 rounded-full">
                    ✅ PAID — {{ $invoice->paid_at?->format('M d, Y') }}
                </div>
            @else
                <div class="bg-yellow-100 text-yellow-700 font-bold text-sm px-4 py-2 rounded-full">
                    ⏳ PAYMENT DUE
                </div>
            @endif
        </div>

        @if($invoice->notes)
        <div class="mt-4 p-3 bg-blue-50 rounded-lg text-xs text-blue-700">
            <strong>Notes:</strong> {{ $invoice->notes }}
        </div>
        @endif
    </div>

    {{-- Footer --}}
    <div class="bg-gray-50 px-8 py-5 text-center border-t border-gray-100">
        <p class="font-semibold text-gray-700 mb-1">Thank you for your business!</p>
        <p class="text-xs text-gray-400">This receipt serves as proof of service and payment. Please keep for your records.</p>
        <p class="text-xs text-gray-300 mt-2">Generated by VulcanizingPro · {{ now()->format('Y-m-d H:i') }}</p>
    </div>

</div>
</body>
</html>
