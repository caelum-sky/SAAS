{{-- resources/views/bookings/create.blade.php --}}
@extends('layouts.app')
@section('title', 'New Booking')
@section('page-title', 'New Booking')

@section('content')
<form method="POST" action="{{ route('bookings.store') }}" class="max-w-3xl space-y-6">
    @csrf

    @if(isset($prefill_hsr))
        <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3 text-sm text-blue-800">
            📋 Pre-filled from Home Service Request <strong>{{ $prefill_hsr->request_number }}</strong>
        </div>
    @endif

    <div class="bg-white rounded-xl border border-steel-200 p-6 space-y-4">
        <h3 class="font-semibold text-steel-700 text-sm uppercase tracking-wide">Customer & Schedule</h3>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Customer *</label>
                <select name="customer_id" required
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                    <option value="">Select customer…</option>
                    @foreach($customers as $customer)
                    <option value="{{ $customer->id }}"
                        {{ (isset($prefill_customer) && $prefill_customer->id == $customer->id) ? 'selected' : '' }}
                        {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                        {{ $customer->name }} — {{ $customer->phone }}
                        {{ $customer->vehicle_plate ? "({$customer->vehicle_plate})" : '' }}
                    </option>
                    @endforeach
                </select>
                <a href="{{ route('customers.create') }}" class="text-xs text-brand-500 hover:underline mt-1 inline-block">
                    + Add new customer
                </a>
            </div>

            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Scheduled Date & Time *</label>
                <input type="datetime-local" name="scheduled_at" required
                    value="{{ old('scheduled_at', now()->addHour()->format('Y-m-d\TH:i')) }}"
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Service Type *</label>
                <select name="service_type" id="serviceTypeSelect" required
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                    <option value="shop" {{ old('service_type') !== 'home' ? 'selected' : '' }}>🏪 Shop Visit</option>
                    @if($shop->offers_home_service)
                    <option value="home" {{ old('service_type') === 'home' ? 'selected' : '' }}>🏠 Home Service</option>
                    @endif
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Assigned Mechanic</label>
                <input type="text" name="assigned_mechanic" value="{{ old('assigned_mechanic') }}"
                    placeholder="Mechanic name"
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>
        </div>

        {{-- Home service fields --}}
        <div id="homeServiceFields" class="hidden space-y-3 p-4 bg-blue-50 rounded-lg border border-blue-100">
            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Customer Address</label>
                <textarea name="customer_address" rows="2"
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500"
                    placeholder="Full address for home service">{{ old('customer_address', isset($prefill_hsr) ? $prefill_hsr->customer_address : '') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Home Service Fee (₱)</label>
                <input type="number" name="home_service_fee" value="{{ old('home_service_fee', 200) }}" step="0.01" min="0"
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>
        </div>
    </div>

    {{-- Services --}}
    <div class="bg-white rounded-xl border border-steel-200 p-6">
        <h3 class="font-semibold text-steel-700 text-sm uppercase tracking-wide mb-4">Services *</h3>

        @if($services->isEmpty())
        <div class="text-center py-6 text-steel-400 text-sm">
            No services added yet.
            <a href="{{ route('services.create') }}" class="text-brand-500 hover:underline">Add services first →</a>
        </div>
        @else
        <div class="space-y-2 max-h-96 overflow-y-auto pr-1">
            @foreach($services->groupBy(fn($s) => $s->category->name ?? 'Uncategorized') as $catName => $catServices)
            <div class="mb-4">
                <div class="text-xs font-semibold text-steel-500 uppercase tracking-wider mb-2">{{ $catName }}</div>
                @foreach($catServices as $service)
                <label class="flex items-center justify-between p-3 rounded-lg border border-steel-100 hover:border-brand-300 hover:bg-brand-50 cursor-pointer transition-colors mb-1">
                    <div class="flex items-center gap-3">
                        <input type="checkbox" name="service_ids[]" value="{{ $service->id }}"
                            {{ in_array($service->id, old('service_ids', [])) ? 'checked' : '' }}
                            class="rounded text-brand-500 focus:ring-brand-500">
                        <div>
                            <div class="text-sm font-medium">{{ $service->name }}</div>
                            @if($service->description)
                            <div class="text-xs text-steel-400">{{ $service->description }}</div>
                            @endif
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-semibold text-brand-600">₱{{ number_format($service->price, 2) }}</div>
                        @if($service->labor_cost > 0)
                        <div class="text-xs text-steel-400">+₱{{ number_format($service->labor_cost, 2) }} labor</div>
                        @endif
                    </div>
                </label>
                @endforeach
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Notes --}}
    <div class="bg-white rounded-xl border border-steel-200 p-6">
        <label class="block text-sm font-medium text-steel-700 mb-1">Notes / Special Instructions</label>
        <textarea name="notes" rows="3"
            class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500"
            placeholder="Any special instructions or notes…">{{ old('notes', isset($prefill_hsr) ? $prefill_hsr->problem_description : '') }}</textarea>
    </div>

    <div class="flex justify-end gap-3">
        <a href="{{ route('bookings.index') }}"
           class="px-5 py-2.5 text-sm border border-steel-200 rounded-lg hover:bg-steel-50 transition-colors">
            Cancel
        </a>
        <button type="submit"
            class="px-6 py-2.5 bg-brand-500 hover:bg-brand-600 text-white text-sm font-medium rounded-lg transition-colors">
            Create Booking
        </button>
    </div>
</form>

@push('scripts')
<script>
    const sel    = document.getElementById('serviceTypeSelect');
    const fields = document.getElementById('homeServiceFields');
    function toggleHome() { fields.classList.toggle('hidden', sel.value !== 'home'); }
    sel.addEventListener('change', toggleHome);
    toggleHome();
</script>
@endpush
@endsection
