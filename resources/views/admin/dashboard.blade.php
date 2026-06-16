{{-- resources/views/admin/dashboard.blade.php --}}
@extends('admin.layouts.admin')

@section('title', 'Overview')
@section('page-title', 'Overview')
@section('page-subtitle', 'Platform-wide statistics and recent activity')

@section('content')

@php
    $colorMap = [
        'blue'    => 'text-blue-700',
        'orange'  => 'text-orange-700',
        'green'   => 'text-green-700',
        'teal'    => 'text-teal-700',
        'purple'  => 'text-purple-700',
        'indigo'  => 'text-indigo-700',
        'yellow'  => 'text-yellow-700',
        'emerald' => 'text-emerald-700',
    ];

    $cards = [
        ['label' => 'Total Users',      'value' => $stats['total_users'],                          'icon' => '👥', 'color' => 'blue'],
        ['label' => 'Shop Owners',      'value' => $stats['shop_owners'],                          'icon' => '🏪', 'color' => 'orange'],
        ['label' => 'Customers',        'value' => $stats['customers'],                            'icon' => '🚗', 'color' => 'green'],
        ['label' => 'Active Shops',     'value' => $stats['active_shops'],                         'icon' => '✅', 'color' => 'teal'],
        ['label' => 'Total Bookings',   'value' => $stats['total_bookings'],                       'icon' => '📅', 'color' => 'purple'],
        ['label' => 'Total Invoices',   'value' => $stats['total_invoices'],                       'icon' => '🧾', 'color' => 'indigo'],
        ['label' => 'Unverified Users', 'value' => $stats['unverified'],                           'icon' => '⚠️', 'color' => 'yellow'],
        ['label' => 'Total Revenue',    'value' => '₱' . number_format($stats['total_revenue'], 0),'icon' => '💰', 'color' => 'emerald'],
    ];
@endphp

{{-- Stats Grid --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @foreach($cards as $card)
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <div class="flex justify-between items-center mb-2">
            <span class="text-xl">{{ $card['icon'] }}</span>
            <span class="text-xs text-slate-400 uppercase tracking-wide font-medium">{{ $card['label'] }}</span>
        </div>
        <div class="text-2xl font-bold {{ $colorMap[$card['color']] }}">{{ $card['value'] }}</div>
    </div>
    @endforeach
</div>

{{-- Recent Registrations --}}
<div class="bg-white rounded-xl border border-slate-200">
    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
        <h2 class="font-semibold text-slate-700">Recent Registrations</h2>
        <a href="{{ route('admin.users') }}" class="text-xs text-red-500 hover:underline">View all →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="text-left px-6 py-2 font-medium text-slate-500">Name</th>
                    <th class="text-left px-6 py-2 font-medium text-slate-500">Email</th>
                    <th class="text-left px-6 py-2 font-medium text-slate-500">Role</th>
                    <th class="text-left px-6 py-2 font-medium text-slate-500">Verified</th>
                    <th class="text-left px-6 py-2 font-medium text-slate-500">Joined</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($recentUsers as $user)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-3 font-medium">{{ $user->name }}</td>
                    <td class="px-6 py-3 text-slate-500">{{ $user->email }}</td>
                    <td class="px-6 py-3">
                        @if($user->role === 'admin')
                            <span class="bg-red-100 text-red-700 text-xs px-2 py-0.5 rounded-full font-medium">Admin</span>
                        @elseif($user->role === 'shop_owner')
                            <span class="bg-orange-100 text-orange-700 text-xs px-2 py-0.5 rounded-full font-medium">Shop Owner</span>
                        @else
                            <span class="bg-blue-100 text-blue-700 text-xs px-2 py-0.5 rounded-full font-medium">Customer</span>
                        @endif
                    </td>
                    <td class="px-6 py-3">
                        @if($user->email_verified_at)
                            <span class="text-green-600 text-xs">✅ Verified</span>
                        @else
                            <span class="text-yellow-600 text-xs">⏳ Pending</span>
                        @endif
                    </td>
                    <td class="px-6 py-3 text-slate-400 text-xs">{{ $user->created_at->format('M d, Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection