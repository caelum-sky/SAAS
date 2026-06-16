{{-- resources/views/invoices/show.blade.php --}}
@extends('layouts.app')
@section('title', $invoice->invoice_number)
@section('page-title', 'Invoice ' . $invoice->invoice_number)

@section('page-actions')
    <a href="{{ route('invoices.receipt', $invoice) }}" target="_blank"
       class="border border-steel-200 hover:bg-steel-50 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
        🖨️ Print Receipt
    </a>
    <a href="{{ route('invoices.pdf', $invoice) }}"
       class="bg-brand-500 hover:bg-brand-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
        ⬇️ Download PDF
    </a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Invoice body --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- Line Items by category --}}
        @php
            $grouped = $invoice->items->groupBy('type');
            $typeLabels = [
                'service'   => ['label' => '⚙️ Services',          'color' => 'blue'],
                'labor'     => ['label' => '🔧 Labor',              'color' => 'orange'],
                'equipment' => ['label' => '🛠️ Equipment & Tools',  'color' => 'purple'],
                'part'      => ['label' => '📦 Parts & Materials',  'color' => 'teal'],
                'discount'  => ['label' => '🏷️ Discounts',         'color' => 'red'],
            ];
        @endphp

        @foreach($typeLabels as $type => $meta)
            @if(isset($grouped[$type]) && $grouped[$type]->count())
            <div class="bg-white rounded-xl border border-steel-200">
                <div class="px-6 py-4 border-b border-steel-100">
                    <h3 class="font-semibold text-steel-700">{{ $meta['label'] }}</h3>
                </div>
                <table class="w-full text-sm">
                    <thead class="bg-steel-50">
                        <tr>
                            <th class="text-left px-6 py-2 font-medium text-steel-500">Item</th>
                            <th class="text-right px-4 py-2 font-medium text-steel-500">Qty</th>
                            <th class="text-right px-4 py-2 font-medium text-steel-500">Unit Price</th>
                            <th class="text-right px-6 py-2 font-medium text-steel-500">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-steel-100">
                        @foreach($grouped[$type] as $item)
                        <tr>
                            <td class="px-6 py-3">
                                <div class="font-medium">{{ $item->name }}</div>
                                @if($item->description)
                                <div class="text-xs text-steel-400">{{ $item->description }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">{{ $item->quantity }}</td>
                            <td class="px-4 py-3 text-right">₱{{ number_format($item->unit_price, 2) }}</td>
                            <td class="px-6 py-3 text-right font-semibold {{ $type === 'discount' ? 'text-red-600' : '' }}">
                                {{ $type === 'discount' ? '-' : '' }}₱{{ number_format($item->total_price, 2) }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        @endforeach

        {{-- Totals breakdown --}}
        <div class="bg-white rounded-xl border border-steel-200 p-6">
            <h3 class="font-semibold text-steel-700 mb-4">Summary Breakdown</h3>
            <div class="space-y-2 text-sm">
                @if($invoice->subtotal_services > 0)
                <div class="flex justify-between py-1 border-b border-steel-100">
                    <span class="text-steel-500">⚙️ Services Subtotal</span>
                    <span>₱{{ number_format($invoice->subtotal_services, 2) }}</span>
                </div>
                @endif
                @if($invoice->subtotal_labor > 0)
                <div class="flex justify-between py-1 border-b border-steel-100">
                    <span class="text-steel-500">🔧 Labor Subtotal</span>
                    <span>₱{{ number_format($invoice->subtotal_labor, 2) }}</span>
                </div>
                @endif
                @if($invoice->subtotal_equipment > 0)
                <div class="flex justify-between py-1 border-b border-steel-100">
                    <span class="text-steel-500">🛠️ Equipment Subtotal</span>
                    <span>₱{{ number_format($invoice->subtotal_equipment, 2) }}</span>
                </div>
                @endif
                @if($invoice->subtotal_parts > 0)
                <div class="flex justify-between py-1 border-b border-steel-100">
                    <span class="text-steel-500">📦 Parts Subtotal</span>
                    <span>₱{{ number_format($invoice->subtotal_parts, 2) }}</span>
                </div>
                @endif
                @if($invoice->home_service_fee > 0)
                <div class="flex justify-between py-1 border-b border-steel-100">
                    <span class="text-steel-500">🏠 Home Service Fee</span>
                    <span>₱{{ number_format($invoice->home_service_fee, 2) }}</span>
                </div>
                @endif
                @if($invoice->discount_amount > 0)
                <div class="flex justify-between py-1 border-b border-steel-100">
                    <span class="text-steel-500">🏷️ Discount {{ $invoice->discount_reason ? "({$invoice->discount_reason})" : '' }}</span>
                    <span class="text-red-600">-₱{{ number_format($invoice->discount_amount, 2) }}</span>
                </div>
                @endif
                <div class="flex justify-between py-1 border-b border-steel-100">
                    <span class="text-steel-500">VAT ({{ $invoice->tax_rate }}%)</span>
                    <span>₱{{ number_format($invoice->tax_amount, 2) }}</span>
                </div>
                <div class="flex justify-between py-3 mt-2 border-t-2 border-steel-200">
                    <span class="font-bold text-steel-800 text-base">TOTAL</span>
                    <span class="font-bold text-brand-600 text-xl">₱{{ number_format($invoice->total_amount, 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="space-y-6">

        {{-- Status & Payment --}}
        <div class="bg-white rounded-xl border border-steel-200 p-6">
            <h3 class="font-semibold text-steel-700 mb-4">Payment Status</h3>
            @if($invoice->status === 'paid')
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 text-center">
                    <div class="text-2xl mb-1">✅</div>
                    <div class="font-semibold text-green-800">PAID</div>
                    <div class="text-xs text-green-600 mt-1">{{ $invoice->paid_at?->format('M d, Y') }}</div>
                    @if($invoice->payment_method)
                    <div class="text-xs text-green-600">via {{ ucfirst($invoice->payment_method) }}</div>
                    @endif
                </div>
            @else
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-center mb-4">
                    <div class="text-2xl mb-1">💳</div>
                    <div class="font-semibold text-yellow-800">UNPAID</div>
                    <div class="text-xs text-yellow-600">Due: {{ $invoice->due_at?->format('M d, Y') ?? 'On demand' }}</div>
                </div>
                <form method="POST" action="{{ route('invoices.mark-paid', $invoice) }}">
                    @csrf @method('PATCH')
                    <select name="payment_method" class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm mb-3 focus:outline-none focus:ring-2 focus:ring-brand-500">
                        <option value="">Payment method…</option>
                        <option value="cash">Cash</option>
                        <option value="gcash">GCash</option>
                        <option value="card">Credit/Debit Card</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="maya">Maya</option>
                    </select>
                    <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white py-2.5 rounded-lg text-sm font-medium transition-colors">
                        ✓ Mark as Paid
                    </button>
                </form>
            @endif
        </div>

        {{-- Customer --}}
        <div class="bg-white rounded-xl border border-steel-200 p-6">
            <h3 class="font-semibold text-steel-700 mb-3">Customer</h3>
            <div class="text-sm space-y-1">
                <div class="font-semibold">{{ $invoice->customer->name }}</div>
                <div class="text-steel-500">{{ $invoice->customer->phone }}</div>
                @if($invoice->customer->email)
                <div class="text-steel-500">{{ $invoice->customer->email }}</div>
                @endif
                @if($invoice->customer->vehicleLabel())
                <div class="mt-2 text-xs bg-steel-50 p-2 rounded">{{ $invoice->customer->vehicleLabel() }}</div>
                @endif
            </div>
        </div>

        {{-- Invoice Meta --}}
        <div class="bg-white rounded-xl border border-steel-200 p-6">
            <h3 class="font-semibold text-steel-700 mb-3">Invoice Info</h3>
            <div class="text-sm space-y-2">
                <div class="flex justify-between">
                    <span class="text-steel-500">Number</span>
                    <span class="font-mono font-semibold text-xs">{{ $invoice->invoice_number }}</span>
                </div>
                @if($invoice->booking)
                <div class="flex justify-between">
                    <span class="text-steel-500">Booking</span>
                    <a href="{{ route('bookings.show', $invoice->booking) }}" class="text-brand-500 hover:underline text-xs">{{ $invoice->booking->booking_number }}</a>
                </div>
                @endif
                <div class="flex justify-between">
                    <span class="text-steel-500">Issued</span>
                    <span>{{ $invoice->issued_at?->format('M d, Y') }}</span>
                </div>
            </div>
        </div>

        {{-- Download buttons --}}
        <div class="bg-steel-50 rounded-xl border border-steel-200 p-4 space-y-2">
            <a href="{{ route('invoices.pdf', $invoice) }}"
               class="flex items-center justify-center gap-2 w-full bg-brand-500 hover:bg-brand-600 text-white py-3 rounded-lg text-sm font-medium transition-colors">
                ⬇️ Download PDF Receipt
            </a>
            <a href="{{ route('invoices.receipt', $invoice) }}" target="_blank"
               class="flex items-center justify-center gap-2 w-full bg-white border border-steel-200 hover:bg-steel-50 text-steel-700 py-2.5 rounded-lg text-sm font-medium transition-colors">
                🖨️ Open Printable Receipt
            </a>
        </div>
    </div>
</div>
@endsection
