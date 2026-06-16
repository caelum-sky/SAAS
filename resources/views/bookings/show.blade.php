{{-- resources/views/bookings/show.blade.php --}}
@extends('layouts.app')
@section('title', $booking->booking_number)
@section('page-title', 'Booking ' . $booking->booking_number)

@section('page-actions')
    @if($booking->status === 'completed')
        @if($booking->invoice)
            <a href="{{ route('invoices.show', $booking->invoice) }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium">🧾 View Invoice</a>
        @else
            <a href="{{ route('invoices.from-booking', $booking) }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium">🧾 Generate Invoice</a>
        @endif
    @endif
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Main info --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- Status Update --}}
        <div class="bg-white rounded-xl border border-steel-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-semibold text-steel-700">Status</h3>
                {!! $booking->statusBadge() !!}
            </div>
            <form method="POST" action="{{ route('bookings.status', $booking) }}" class="flex items-center gap-3">
                @csrf @method('PATCH')
                <select name="status" class="flex-1 border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                    @foreach(['pending','confirmed','in_progress','completed','cancelled'] as $s)
                        <option value="{{ $s }}" {{ $booking->status === $s ? 'selected' : '' }}>{{ ucwords(str_replace('_',' ',$s)) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 bg-brand-500 hover:bg-brand-600 text-white text-sm rounded-lg">Update</button>
            </form>
        </div>

        {{-- Services --}}
        <div class="bg-white rounded-xl border border-steel-200">
            <div class="px-6 py-4 border-b border-steel-100">
                <h3 class="font-semibold text-steel-700">Services</h3>
            </div>
            <div class="divide-y divide-steel-100">
                @forelse($booking->services as $service)
                <div class="px-6 py-4 flex justify-between">
                    <div>
                        <div class="font-medium text-sm">{{ $service->name }}</div>
                        <div class="text-xs text-steel-400">{{ $service->category->name ?? '' }} · Qty: {{ $service->pivot->quantity }}</div>
                    </div>
                    <div class="text-right text-sm">
                        <div class="font-semibold">₱{{ number_format($service->pivot->unit_price * $service->pivot->quantity, 2) }}</div>
                        @if($service->pivot->labor_cost > 0)
                        <div class="text-xs text-steel-400">+₱{{ number_format($service->pivot->labor_cost, 2) }} labor</div>
                        @endif
                    </div>
                </div>
                @empty
                <div class="px-6 py-4 text-sm text-steel-400">No services attached.</div>
                @endforelse
            </div>
        </div>

        {{-- Equipment Used --}}
        @if($booking->equipment->count())
        <div class="bg-white rounded-xl border border-steel-200">
            <div class="px-6 py-4 border-b border-steel-100">
                <h3 class="font-semibold text-steel-700">Equipment Used</h3>
            </div>
            <div class="divide-y divide-steel-100">
                @foreach($booking->equipment as $eq)
                <div class="px-6 py-3 flex justify-between text-sm">
                    <div>{{ $eq->name }} <span class="text-xs text-steel-400">× {{ $eq->pivot->quantity_used }}</span></div>
                    <div class="font-semibold">₱{{ number_format($eq->pivot->usage_cost, 2) }}</div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if($booking->notes)
        <div class="bg-white rounded-xl border border-steel-200 p-6">
            <h3 class="font-semibold text-steel-700 mb-2">Notes</h3>
            <p class="text-sm text-steel-600">{{ $booking->notes }}</p>
        </div>
        @endif
    </div>

    {{-- Sidebar --}}
    <div class="space-y-6">

        {{-- Customer --}}
        <div class="bg-white rounded-xl border border-steel-200 p-6">
            <h3 class="font-semibold text-steel-700 mb-4">Customer</h3>
            <div class="space-y-2 text-sm">
                <div class="font-semibold text-lg">{{ $booking->customer->name }}</div>
                <div class="text-steel-500">📞 {{ $booking->customer->phone }}</div>
                @if($booking->customer->email)
                <div class="text-steel-500">✉️ {{ $booking->customer->email }}</div>
                @endif
                @if($booking->customer->vehicleLabel())
                <div class="mt-3 p-3 bg-steel-50 rounded-lg">
                    <div class="text-xs text-steel-400 mb-1">Vehicle</div>
                    <div class="font-medium">{{ $booking->customer->vehicleLabel() }}</div>
                    @if($booking->customer->vehicle_plate)
                    <div class="text-xs text-steel-500 mt-1 font-mono bg-yellow-100 inline-block px-2 py-0.5 rounded">{{ $booking->customer->vehicle_plate }}</div>
                    @endif
                </div>
                @endif
            </div>
            <a href="{{ route('customers.show', $booking->customer) }}" class="mt-4 block text-center text-xs text-brand-500 hover:underline">View customer history →</a>
        </div>

        {{-- Booking Details --}}
        <div class="bg-white rounded-xl border border-steel-200 p-6">
            <h3 class="font-semibold text-steel-700 mb-4">Details</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-steel-500">Type</span>
                    <span>{{ $booking->service_type === 'home' ? '🏠 Home Service' : '🏪 Shop Visit' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-steel-500">Scheduled</span>
                    <span>{{ $booking->scheduled_at->format('M d, Y g:i A') }}</span>
                </div>
                @if($booking->assigned_mechanic)
                <div class="flex justify-between">
                    <span class="text-steel-500">Mechanic</span>
                    <span>{{ $booking->assigned_mechanic }}</span>
                </div>
                @endif
                @if($booking->home_service_fee > 0)
                <div class="flex justify-between">
                    <span class="text-steel-500">Home Service Fee</span>
                    <span class="font-semibold text-brand-600">₱{{ number_format($booking->home_service_fee, 2) }}</span>
                </div>
                @endif
                @if($booking->customer_address)
                <div>
                    <div class="text-steel-500 mb-1">Address</div>
                    <div class="text-xs bg-steel-50 p-2 rounded">{{ $booking->customer_address }}</div>
                </div>
                @endif
            </div>
        </div>

        @if($booking->invoice)
        <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-sm">
            <div class="font-semibold text-green-800 mb-2">✅ Invoice Issued</div>
            <div class="text-green-700">{{ $booking->invoice->invoice_number }}</div>
            <div class="text-green-700 font-semibold">₱{{ number_format($booking->invoice->total_amount, 2) }}</div>
            <div class="flex gap-2 mt-3">
                <a href="{{ route('invoices.show', $booking->invoice) }}" class="text-xs text-green-700 hover:underline">View</a>
                <a href="{{ route('invoices.pdf', $booking->invoice) }}" class="text-xs text-green-700 hover:underline">Download PDF</a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
