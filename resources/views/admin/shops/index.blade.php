@extends('admin.layouts.admin')
@section('title', 'Manage Users')
@section('page-title', 'All Users')

@section('content')

<main class="flex-1 p-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-slate-800">All Shops</h1>
        <span class="text-sm text-slate-400">{{ $shops->total() }} total</span>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 text-sm mb-5">✅ {{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">Shop</th>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">Owner</th>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">Location</th>
                    <th class="text-center px-5 py-3 font-semibold text-slate-600">Bookings</th>
                    <th class="text-center px-5 py-3 font-semibold text-slate-600">Status</th>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($shops as $shop)
                <tr class="hover:bg-slate-50">
                    <td class="px-5 py-3">
                        <div class="font-medium">{{ $shop->name }}</div>
                        <div class="text-xs text-slate-400">{{ $shop->phone }}</div>
                        @if($shop->offers_home_service)
                        <span class="text-xs bg-orange-100 text-orange-600 px-1.5 py-0.5 rounded font-medium">🏠 Home Service</span>
                        @endif
                    </td>
                    <td class="px-5 py-3">
                        <div class="font-medium">{{ $shop->owner->name }}</div>
                        <div class="text-xs text-slate-400">{{ $shop->owner->email }}</div>
                    </td>
                    <td class="px-5 py-3 text-slate-500 text-xs">{{ $shop->city }}</td>
                    <td class="px-5 py-3 text-center">
                        <span class="font-semibold">{{ $shop->bookings_count }}</span>
                    </td>
                    <td class="px-5 py-3 text-center">
                        <form method="POST" action="{{ route('admin.shops.toggle', $shop) }}">
                            @csrf @method('PATCH')
                            <button type="submit"
                                class="text-xs font-medium px-3 py-1 rounded-full transition-colors
                                {{ $shop->is_active
                                    ? 'bg-green-100 text-green-700 hover:bg-green-200'
                                    : 'bg-red-100 text-red-700 hover:bg-red-200' }}">
                                {{ $shop->is_active ? '✅ Active' : '🚫 Suspended' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-5 py-3">
                        <form method="POST" action="{{ route('admin.shops.destroy', $shop) }}"
                              onsubmit="return confirm('Delete shop {{ addslashes($shop->name) }}? This cannot be undone.')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-400 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-10 text-center text-slate-400">No shops registered yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-4 border-t border-slate-100">{{ $shops->links() }}</div>
    </div>
</main>

@endsection