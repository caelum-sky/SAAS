{{-- resources/views/customers/show.blade.php --}}
@extends('layouts.app')
@section('title', $customer->name)
@section('page-title', $customer->name)

@section('page-actions')
    <a href="{{ route('customers.edit', $customer) }}" class="border border-steel-200 hover:bg-steel-50 px-4 py-2 rounded-lg text-sm font-medium">Edit</a>
    <a href="{{ route('bookings.create') }}?customer_id={{ $customer->id }}" class="bg-brand-500 hover:bg-brand-600 text-white px-4 py-2 rounded-lg text-sm font-medium">+ New Booking</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Customer card --}}
    <div class="space-y-4">
        <div class="bg-white rounded-xl border border-steel-200 p-6">
            <div class="flex items-center gap-4 mb-5">
                <div class="w-14 h-14 bg-brand-100 rounded-full flex items-center justify-center text-2xl font-bold text-brand-600">
                    {{ strtoupper(substr($customer->name, 0, 1)) }}
                </div>
                <div>
                    <h2 class="font-bold text-lg text-steel-800">{{ $customer->name }}</h2>
                    <p class="text-sm text-steel-500">Customer since {{ $customer->created_at->format('M Y') }}</p>
                </div>
            </div>
            <div class="space-y-2.5 text-sm">
                <div class="flex items-center gap-2 text-steel-600"><span>📞</span> {{ $customer->phone }}</div>
                @if($customer->email) <div class="flex items-center gap-2 text-steel-600"><span>✉️</span> {{ $customer->email }}</div> @endif
                @if($customer->address) <div class="flex items-center gap-2 text-steel-600"><span>📍</span> {{ $customer->address }}</div> @endif
            </div>
        </div>

        @if($customer->vehicleLabel())
        <div class="bg-white rounded-xl border border-steel-200 p-6">
            <h3 class="font-semibold text-steel-700 mb-3 text-sm uppercase tracking-wide">🚗 Vehicle</h3>
            <div class="space-y-2 text-sm">
                <div class="font-semibold text-steel-800 text-base">{{ $customer->vehicleLabel() }}</div>
                @if($customer->vehicle_type) <div class="text-steel-500">{{ ucfirst($customer->vehicle_type) }}</div> @endif
                @if($customer->vehicle_plate)
                <div class="mt-2">
                    <span class="bg-yellow-100 border border-yellow-300 text-yellow-800 font-mono font-bold text-sm px-3 py-1 rounded">
                        {{ $customer->vehicle_plate }}
                    </span>
                </div>
                @endif
            </div>
        </div>
        @endif

        <div class="bg-white rounded-xl border border-steel-200 p-6">
            <h3 class="font-semibold text-steel-700 mb-3 text-sm uppercase tracking-wide">Summary</h3>
            <div class="grid grid-cols-2 gap-3">
                <div class="bg-blue-50 rounded-lg p-3 text-center">
                    <div class="text-2xl font-bold text-blue-700">{{ $customer->bookings->count() }}</div>
                    <div class="text-xs text-blue-500 mt-0.5">Bookings</div>
                </div>
                <div class="bg-green-50 rounded-lg p-3 text-center">
                    <div class="text-2xl font-bold text-green-700">{{ $customer->invoices->count() }}</div>
                    <div class="text-xs text-green-500 mt-0.5">Invoices</div>
                </div>
                <div class="col-span-2 bg-brand-50 rounded-lg p-3 text-center">
                    <div class="text-xl font-bold text-brand-600">
                        ₱{{ number_format($customer->invoices->where('status','paid')->sum('total_amount'), 2) }}
                    </div>
                    <div class="text-xs text-brand-400 mt-0.5">Total Spent</div>
                </div>
            </div>
        </div>
    </div>

    {{-- History --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- Booking history --}}
        <div class="bg-white rounded-xl border border-steel-200">
            <div class="px-6 py-4 border-b border-steel-100 flex items-center justify-between">
                <h3 class="font-semibold text-steel-700">Booking History</h3>
                <span class="text-xs text-steel-400">{{ $customer->bookings->count() }} total</span>
            </div>
            <div class="divide-y divide-steel-100">
                @forelse($customer->bookings->sortByDesc('scheduled_at')->take(10) as $booking)
                <div class="px-6 py-3 flex items-center justify-between hover:bg-steel-50">
                    <div>
                        <div class="font-medium text-sm">{{ $booking->booking_number }}</div>
                        <div class="text-xs text-steel-400">
                            {{ $booking->scheduled_at->format('M d, Y') }} ·
                            {{ $booking->services->pluck('name')->implode(', ') }}
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        {!! $booking->statusBadge() !!}
                        <a href="{{ route('bookings.show', $booking) }}" class="text-xs text-brand-500 hover:underline">View</a>
                    </div>
                </div>
                @empty
                <div class="px-6 py-6 text-sm text-steel-400 text-center">No bookings yet.</div>
                @endforelse
            </div>
        </div>

        {{-- Invoice history --}}
        <div class="bg-white rounded-xl border border-steel-200">
            <div class="px-6 py-4 border-b border-steel-100 flex items-center justify-between">
                <h3 class="font-semibold text-steel-700">Invoice History</h3>
                <span class="text-xs text-steel-400">{{ $customer->invoices->count() }} total</span>
            </div>
            <div class="divide-y divide-steel-100">
                @forelse($customer->invoices->sortByDesc('issued_at')->take(10) as $invoice)
                <div class="px-6 py-3 flex items-center justify-between hover:bg-steel-50">
                    <div>
                        <div class="font-medium text-sm font-mono">{{ $invoice->invoice_number }}</div>
                        <div class="text-xs text-steel-400">{{ $invoice->issued_at?->format('M d, Y') }}</div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="font-semibold text-sm">₱{{ number_format($invoice->total_amount, 2) }}</span>
                        @if($invoice->status === 'paid') <span class="badge-green">Paid</span>
                        @elseif($invoice->status === 'issued') <span class="badge-yellow">Unpaid</span>
                        @else <span class="badge-gray">{{ ucfirst($invoice->status) }}</span>
                        @endif
                        <a href="{{ route('invoices.show', $invoice) }}" class="text-xs text-brand-500 hover:underline">View</a>
                        <a href="{{ route('invoices.pdf', $invoice) }}" class="text-xs text-steel-400 hover:underline">PDF</a>
                    </div>
                </div>
                @empty
                <div class="px-6 py-6 text-sm text-steel-400 text-center">No invoices yet.</div>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection
