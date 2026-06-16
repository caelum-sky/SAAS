{{-- resources/views/dashboard/customer.blade.php --}}
@extends('layouts.customer')

@section('title', 'My Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Find a shop and book a service for your vehicle')

@section('content')

{{-- Stats row --}}
@php
    $totalBookings = \App\Models\Booking::whereHas('customer', fn($q) => $q->where('user_id', auth()->id()))->count();
    $doneBookings  = \App\Models\Booking::whereHas('customer', fn($q) => $q->where('user_id', auth()->id()))->where('status','completed')->count();
    $pendingBookings = \App\Models\Booking::whereHas('customer', fn($q) => $q->where('user_id', auth()->id()))->whereIn('status',['pending','confirmed','in_progress'])->count();
@endphp

<div class="grid grid-cols-3 gap-4 mb-7">
    @foreach([
        ['icon'=>'📅','label'=>'Total Bookings','value'=>$totalBookings,  'color'=>'bg-blue-50 text-blue-700',  'border'=>'border-blue-100'],
        ['icon'=>'✅','label'=>'Completed',      'value'=>$doneBookings,   'color'=>'bg-green-50 text-green-700','border'=>'border-green-100'],
        ['icon'=>'⏳','label'=>'Active',         'value'=>$pendingBookings,'color'=>'bg-orange-50 text-orange-700','border'=>'border-orange-100'],
    ] as $card)
    <div class="bg-white rounded-2xl border {{ $card['border'] }} p-5 flex items-center gap-4">
        <div class="w-12 h-12 {{ $card['color'] }} rounded-xl flex items-center justify-center text-2xl flex-shrink-0">{{ $card['icon'] }}</div>
        <div>
            <div class="text-2xl font-black text-slate-800">{{ $card['value'] }}</div>
            <div class="text-xs text-slate-400 font-medium">{{ $card['label'] }}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 xl:grid-cols-5 gap-6">

    {{-- Available Shops (3/5) --}}
    <div class="xl:col-span-3 space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-700 flex items-center gap-2">
                <span class="w-7 h-7 bg-orange-100 rounded-lg flex items-center justify-center text-sm">🏪</span>
                Available Shops
            </h2>
            <span class="text-xs text-slate-400">{{ $shops->count() }} shops found</span>
        </div>

        @forelse($shops as $shop)
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden hover:shadow-md hover:border-orange-200 transition-all group">
            <div class="flex">
                {{-- Color strip --}}
                <div class="w-1.5 bg-gradient-to-b from-orange-400 to-orange-600 flex-shrink-0"></div>
                <div class="flex-1 p-5">
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <div>
                            <h3 class="font-bold text-slate-800 text-base group-hover:text-orange-600 transition-colors">{{ $shop->name }}</h3>
                            <div class="flex items-center gap-1.5 text-xs text-slate-400 mt-0.5">
                                <span>📍</span>
                                <span>{{ $shop->address }}, {{ $shop->city }}</span>
                            </div>
                        </div>
                        @if($shop->offers_home_service)
                        <span class="bg-orange-50 text-orange-600 border border-orange-100 text-xs font-semibold px-2.5 py-1 rounded-full flex-shrink-0">
                            🏠 Home Service
                        </span>
                        @endif
                    </div>

                    {{-- Shop info --}}
                    <div class="flex items-center gap-4 text-xs text-slate-500 mb-4">
                        <a href="tel:{{ $shop->phone }}" class="flex items-center gap-1.5 hover:text-orange-500 transition-colors">
                            <span>📞</span> {{ $shop->phone }}
                        </a>
                        @if($shop->email)
                        <span class="flex items-center gap-1.5">
                            <span>✉️</span> {{ $shop->email }}
                        </span>
                        @endif
                    </div>

                    {{-- Service categories --}}
                    @if($shop->categories && $shop->categories->count())
                    <div class="flex flex-wrap gap-1.5 mb-4">
                        @foreach($shop->categories->take(5) as $cat)
                        <span class="text-xs bg-slate-50 border border-slate-100 text-slate-500 px-2 py-0.5 rounded-full">
                            {{ $cat->icon }} {{ $cat->name }}
                        </span>
                        @endforeach
                    </div>
                    @endif

                    {{-- Actions --}}
                    <div class="flex gap-2">
                        @if($shop->offers_home_service)
                        <a href="{{ route('home-service.public', $shop->slug) }}"
                           class="flex-1 bg-orange-500 hover:bg-orange-600 text-white text-xs font-semibold py-2.5 px-4 rounded-xl text-center transition-colors shadow-sm shadow-orange-200">
                            🏠 Request Home Service
                        </a>
                        @endif
                        <button onclick="openContact('{{ addslashes($shop->name) }}','{{ $shop->phone }}','{{ $shop->address }}, {{ $shop->city }}')"
                            class="border border-slate-200 hover:border-orange-300 hover:bg-orange-50 text-slate-600 hover:text-orange-600 text-xs font-semibold py-2.5 px-4 rounded-xl transition-colors">
                            📞 Contact
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-2xl border border-dashed border-slate-200 p-12 text-center">
            <div class="text-5xl mb-3">🔧</div>
            <p class="font-semibold text-slate-500">No shops available yet</p>
            <p class="text-sm text-slate-400 mt-1">Check back later.</p>
        </div>
        @endforelse
    </div>

    {{-- Booking History (2/5) --}}
    <div class="xl:col-span-2">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden sticky top-6">
            <div class="px-5 py-4 border-b border-slate-50 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-700 flex items-center gap-2">
                    <span>📅</span> My Bookings
                </h2>
                <span class="text-xs text-slate-400">Recent</span>
            </div>

            <div class="divide-y divide-slate-50 max-h-96 overflow-y-auto">
                @forelse($myBookings as $booking)
                <div class="px-5 py-3.5">
                    <div class="flex items-start justify-between gap-2 mb-1">
                        <span class="font-mono text-xs font-bold text-slate-600">{{ $booking->booking_number }}</span>
                        @php
                            $cls = ['pending'=>'bg-yellow-100 text-yellow-700','confirmed'=>'bg-blue-100 text-blue-700',
                                    'in_progress'=>'bg-orange-100 text-orange-700','completed'=>'bg-green-100 text-green-700',
                                    'cancelled'=>'bg-red-100 text-red-700'][$booking->status] ?? 'bg-gray-100 text-gray-600';
                        @endphp
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $cls }} flex-shrink-0">
                            {{ ucwords(str_replace('_',' ',$booking->status)) }}
                        </span>
                    </div>
                    <div class="text-xs text-slate-400">
                        {{ $booking->shop->name ?? '—' }}
                    </div>
                    <div class="text-xs text-slate-400 mt-0.5">
                        {{ $booking->scheduled_at->format('M d, Y · g:i A') }}
                    </div>
                    @if($booking->services->count())
                    <div class="text-xs text-slate-500 mt-1 truncate">
                        {{ $booking->services->pluck('name')->implode(' · ') }}
                    </div>
                    @endif
                </div>
                @empty
                <div class="px-5 py-10 text-center">
                    <div class="text-3xl mb-2">📋</div>
                    <p class="text-sm text-slate-400 font-medium">No bookings yet</p>
                    <p class="text-xs text-slate-300 mt-1">Request a home service to get started</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

</div>

{{-- Contact Modal --}}
<div id="contactModal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-sm p-7 text-center">
        <div class="w-16 h-16 bg-orange-100 rounded-2xl flex items-center justify-center text-4xl mx-auto mb-4">🔧</div>
        <h3 class="font-black text-slate-800 text-xl" id="cName"></h3>
        <p class="text-sm text-slate-400 mt-1 mb-5" id="cAddress"></p>
        <a id="cPhone" href="#"
           class="flex items-center justify-center gap-2 w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-3.5 rounded-2xl text-sm transition-colors shadow-lg shadow-orange-200">
            📞 Call Shop
        </a>
        <button onclick="document.getElementById('contactModal').classList.add('hidden')"
            class="mt-3 w-full text-sm text-slate-400 hover:text-slate-600 py-2 transition-colors">
            Close
        </button>
    </div>
</div>

@push('scripts')
<script>
function openContact(name, phone, address) {
    document.getElementById('cName').textContent    = name;
    document.getElementById('cAddress').textContent = address;
    const a = document.getElementById('cPhone');
    a.href = 'tel:' + phone;
    a.innerHTML = '📞 Call ' + phone;
    document.getElementById('contactModal').classList.remove('hidden');
}
</script>
@endpush
@endsection