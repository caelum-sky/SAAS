{{-- resources/views/dashboard/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('page-actions')
    <a href="{{ route('bookings.create') }}"
       class="bg-brand-500 hover:bg-brand-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
        + New Booking
    </a>
@endsection

@section('content')
{{-- Stats Grid --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @php
        $cards = [
            ['label' => "Today's Bookings",    'value' => $stats['bookings_today'],    'color' => 'bg-blue-50 border-blue-200',    'text' => 'text-blue-700',   'icon' => '📅'],
            ['label' => 'Pending Bookings',    'value' => $stats['bookings_pending'],  'color' => 'bg-yellow-50 border-yellow-200','text' => 'text-yellow-700', 'icon' => '⏳'],
            ['label' => 'In Progress',         'value' => $stats['bookings_progress'], 'color' => 'bg-orange-50 border-orange-200','text' => 'text-orange-700', 'icon' => '🔧'],
            ['label' => 'Home Service Pending','value' => $stats['hsr_pending'],       'color' => 'bg-purple-50 border-purple-200','text' => 'text-purple-700', 'icon' => '🏠'],
            ['label' => "Revenue Today",       'value' => '₱'.number_format($stats['revenue_today'], 2), 'color' => 'bg-green-50 border-green-200','text' => 'text-green-700', 'icon' => '💰'],
            ['label' => 'Revenue This Month',  'value' => '₱'.number_format($stats['revenue_month'], 2),'color' => 'bg-emerald-50 border-emerald-200','text' => 'text-emerald-700','icon' => '📈'],
            ['label' => 'Unpaid Invoices',     'value' => $stats['invoices_unpaid'],   'color' => 'bg-red-50 border-red-200',      'text' => 'text-red-700',    'icon' => '🧾'],
            ['label' => 'Total Customers',     'value' => $stats['total_customers'],   'color' => 'bg-slate-50 border-slate-200',  'text' => 'text-slate-700',  'icon' => '👥'],
        ];
    @endphp
    @foreach($cards as $card)
    <div class="bg-white border {{ $card['color'] }} rounded-xl p-4 border">
        <div class="flex items-center justify-between mb-2">
            <span class="text-2xl">{{ $card['icon'] }}</span>
            <span class="text-xs text-steel-400 font-medium uppercase tracking-wide">{{ $card['label'] }}</span>
        </div>
        <div class="text-2xl font-bold {{ $card['text'] }}">{{ $card['value'] }}</div>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Recent Bookings --}}
    <div class="lg:col-span-2 bg-white rounded-xl border border-steel-200">
        <div class="flex items-center justify-between px-5 py-4 border-b border-steel-100">
            <h2 class="font-semibold text-steel-800">Recent Bookings</h2>
            <a href="{{ route('bookings.index') }}" class="text-xs text-brand-500 hover:underline">View all →</a>
        </div>
        <div class="divide-y divide-steel-100">
            @forelse($recentBookings as $booking)
            <div class="px-5 py-3 flex items-center justify-between hover:bg-steel-50 transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-steel-100 rounded-full flex items-center justify-center text-sm font-bold text-steel-600">
                        {{ strtoupper(substr($booking->customer->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="text-sm font-medium">{{ $booking->customer->name }}</div>
                        <div class="text-xs text-steel-400">{{ $booking->booking_number }} · {{ $booking->scheduled_at->format('M d, g:i A') }}</div>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    {!! $booking->statusBadge() !!}
                    <a href="{{ route('bookings.show', $booking) }}" class="text-xs text-brand-500 hover:underline">View</a>
                </div>
            </div>
            @empty
            <div class="px-5 py-8 text-center text-steel-400 text-sm">No bookings yet. <a href="{{ route('bookings.create') }}" class="text-brand-500 hover:underline">Create one →</a></div>
            @endforelse
        </div>
    </div>

    {{-- Right column --}}
    <div class="space-y-6">

        {{-- Home Service Requests --}}
        <div class="bg-white rounded-xl border border-steel-200">
            <div class="flex items-center justify-between px-5 py-4 border-b border-steel-100">
                <h2 class="font-semibold text-steel-800">🏠 Home Service</h2>
                <a href="{{ route('home-services.index') }}" class="text-xs text-brand-500 hover:underline">View all →</a>
            </div>
            @forelse($hsrPending as $hsr)
            <div class="px-5 py-3 border-b border-steel-100 last:border-0">
                <div class="flex justify-between items-start">
                    <div>
                        <div class="text-sm font-medium">{{ $hsr->customer_name }}</div>
                        <div class="text-xs text-steel-400 truncate max-w-[160px]">{{ $hsr->problem_description }}</div>
                    </div>
                    @if($hsr->urgency === 'emergency')
                        <span class="badge-red">🚨 Emergency</span>
                    @elseif($hsr->urgency === 'urgent')
                        <span class="badge-orange">⚡ Urgent</span>
                    @else
                        <span class="badge-gray">Normal</span>
                    @endif
                </div>
            </div>
            @empty
            <div class="px-5 py-6 text-center text-steel-400 text-sm">No pending requests.</div>
            @endforelse
        </div>

        {{-- Recent Invoices --}}
        <div class="bg-white rounded-xl border border-steel-200">
            <div class="flex items-center justify-between px-5 py-4 border-b border-steel-100">
                <h2 class="font-semibold text-steel-800">Recent Invoices</h2>
                <a href="{{ route('invoices.index') }}" class="text-xs text-brand-500 hover:underline">View all →</a>
            </div>
            @forelse($recentInvoices as $invoice)
            <div class="px-5 py-3 border-b border-steel-100 last:border-0 flex justify-between items-center">
                <div>
                    <div class="text-sm font-medium">{{ $invoice->invoice_number }}</div>
                    <div class="text-xs text-steel-400">{{ $invoice->customer->name }}</div>
                </div>
                <div class="text-right">
                    <div class="text-sm font-semibold">₱{{ number_format($invoice->total_amount, 2) }}</div>
                    @if($invoice->status === 'paid')
                        <span class="badge-green">Paid</span>
                    @elseif($invoice->status === 'issued')
                        <span class="badge-yellow">Unpaid</span>
                    @else
                        <span class="badge-gray">{{ ucfirst($invoice->status) }}</span>
                    @endif
                </div>
            </div>
            @empty
            <div class="px-5 py-6 text-center text-steel-400 text-sm">No invoices yet.</div>
            @endforelse
        </div>

    </div>
</div>
@endsection