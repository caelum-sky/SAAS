{{-- resources/views/home-services/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Home Service Requests')
@section('page-title', 'Home Service Requests')

@section('page-actions')
    <a href="{{ route('home-service.public', $shop->slug) }}" target="_blank"
       class="border border-steel-200 hover:bg-steel-50 px-4 py-2 rounded-lg text-sm font-medium text-steel-600">
        🔗 Public Request Form
    </a>
@endsection

@section('content')
<div class="bg-white rounded-xl border border-steel-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-steel-50 border-b border-steel-200">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-steel-600">Request #</th>
                    <th class="text-left px-5 py-3 font-semibold text-steel-600">Customer</th>
                    <th class="text-left px-5 py-3 font-semibold text-steel-600">Problem</th>
                    <th class="text-left px-5 py-3 font-semibold text-steel-600">Urgency</th>
                    <th class="text-left px-5 py-3 font-semibold text-steel-600">Status</th>
                    <th class="text-left px-5 py-3 font-semibold text-steel-600">Requested</th>
                    <th class="text-left px-5 py-3 font-semibold text-steel-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-steel-100">
                @forelse($requests as $hsr)
                <tr class="hover:bg-steel-50 transition-colors">
                    <td class="px-5 py-3 font-mono text-xs font-semibold text-steel-700">{{ $hsr->request_number }}</td>
                    <td class="px-5 py-3">
                        <div class="font-medium">{{ $hsr->customer_name }}</div>
                        <div class="text-xs text-steel-400">{{ $hsr->customer_phone }}</div>
                    </td>
                    <td class="px-5 py-3 max-w-xs">
                        <div class="text-xs text-steel-600 truncate" title="{{ $hsr->problem_description }}">{{ $hsr->problem_description }}</div>
                        @if($hsr->vehicle_make) <div class="text-xs text-steel-400">{{ $hsr->vehicle_make }} {{ $hsr->vehicle_model }} {{ $hsr->vehicle_plate }}</div> @endif
                    </td>
                    <td class="px-5 py-3">
                        @if($hsr->urgency === 'emergency') <span class="badge-red">🚨 Emergency</span>
                        @elseif($hsr->urgency === 'urgent') <span class="badge-orange">⚡ Urgent</span>
                        @else <span class="badge-gray">Normal</span>
                        @endif
                    </td>
                    <td class="px-5 py-3">
                        @php
                            $statusMap = ['pending' => 'badge-yellow', 'accepted' => 'badge-blue', 'dispatched' => 'badge-orange', 'completed' => 'badge-green', 'cancelled' => 'badge-red'];
                        @endphp
                        <span class="{{ $statusMap[$hsr->status] ?? 'badge-gray' }}">{{ ucfirst($hsr->status) }}</span>
                    </td>
                    <td class="px-5 py-3 text-xs text-steel-500">{{ $hsr->requested_at?->format('M d, g:i A') ?? $hsr->created_at->format('M d') }}</td>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-2">
                            {{-- Quick status update --}}
                            <form method="POST" action="{{ route('home-services.status', $hsr) }}" class="inline">
                                @csrf @method('PATCH')
                                <select name="status" onchange="this.form.submit()"
                                    class="text-xs border border-steel-200 rounded px-1.5 py-1 focus:outline-none focus:ring-1 focus:ring-brand-500">
                                    @foreach(['pending','accepted','dispatched','completed','cancelled'] as $s)
                                    <option value="{{ $s }}" {{ $hsr->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                    @endforeach
                                </select>
                            </form>
                            @if(!$hsr->converted_to_booking_id)
                            <a href="{{ route('bookings.from-hsr', $hsr) }}" class="text-xs text-brand-500 hover:underline whitespace-nowrap">→ Book</a>
                            @else
                            <span class="text-xs text-green-600">✓ Booked</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-5 py-12 text-center text-steel-400">No home service requests yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 border-t border-steel-100">{{ $requests->links() }}</div>
</div>
@endsection
