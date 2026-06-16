{{-- resources/views/bookings/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Bookings')
@section('page-title', 'Bookings')

@section('page-actions')
    <a href="{{ route('bookings.create') }}"
       class="bg-brand-500 hover:bg-brand-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
        + New Booking
    </a>
@endsection

@section('content')
<div class="bg-white rounded-xl border border-steel-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-steel-50 border-b border-steel-200">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-steel-600">Booking #</th>
                    <th class="text-left px-5 py-3 font-semibold text-steel-600">Customer</th>
                    <th class="text-left px-5 py-3 font-semibold text-steel-600">Type</th>
                    <th class="text-left px-5 py-3 font-semibold text-steel-600">Scheduled</th>
                    <th class="text-left px-5 py-3 font-semibold text-steel-600">Status</th>
                    <th class="text-left px-5 py-3 font-semibold text-steel-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-steel-100">
                @forelse($bookings as $booking)
                <tr class="hover:bg-steel-50 transition-colors">
                    <td class="px-5 py-3 font-mono text-xs font-semibold text-steel-700">
                        {{ $booking->booking_number }}
                    </td>
                    <td class="px-5 py-3">
                        <div class="font-medium">{{ $booking->customer->name }}</div>
                        <div class="text-xs text-steel-400">{{ $booking->customer->vehicle_plate }}</div>
                    </td>
                    <td class="px-5 py-3">
                        @if($booking->service_type === 'home')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                🏠 Home
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                                🏪 Shop
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-steel-600">
                        {{ $booking->scheduled_at->format('M d, Y g:i A') }}
                    </td>
                    <td class="px-5 py-3">
                        @php
                            $statusClasses = [
                                'pending'     => 'bg-yellow-100 text-yellow-800',
                                'confirmed'   => 'bg-blue-100 text-blue-800',
                                'in_progress' => 'bg-orange-100 text-orange-800',
                                'completed'   => 'bg-green-100 text-green-800',
                                'cancelled'   => 'bg-red-100 text-red-800',
                            ];
                            $cls = $statusClasses[$booking->status] ?? 'bg-gray-100 text-gray-700';
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $cls }}">
                            {{ ucwords(str_replace('_', ' ', $booking->status)) }}
                        </span>
                    </td>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('bookings.show', $booking) }}"
                               class="text-brand-500 hover:underline text-xs font-medium">View</a>
                            @if($booking->status === 'completed' && !$booking->invoice)
                                <a href="{{ route('invoices.from-booking', $booking) }}"
                                   class="text-green-600 hover:underline text-xs font-medium">→ Invoice</a>
                            @elseif($booking->invoice)
                                <a href="{{ route('invoices.show', $booking->invoice) }}"
                                   class="text-green-600 hover:underline text-xs font-medium">Receipt</a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-16 text-center">
                        <div class="text-4xl mb-3">📅</div>
                        <p class="text-steel-500 font-medium">No bookings yet</p>
                        <a href="{{ route('bookings.create') }}"
                           class="mt-2 inline-block text-brand-500 hover:underline text-sm">
                            Create your first booking →
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($bookings->hasPages())
    <div class="px-5 py-4 border-t border-steel-100">
        {{ $bookings->links() }}
    </div>
    @endif
</div>
@endsection
