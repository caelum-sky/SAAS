{{-- resources/views/shops/_form.blade.php --}}
@php $s = $shop ?? null; @endphp

<div class="bg-white rounded-xl border border-steel-200 p-6 space-y-4">
    <h3 class="font-semibold text-steel-700 text-sm uppercase tracking-wide">Shop Details</h3>
    <div class="grid grid-cols-2 gap-4">
        <div class="col-span-2">
            <label class="block text-sm font-medium text-steel-700 mb-1">Shop Name *</label>
            <input type="text" name="name" value="{{ old('name', $s?->name) }}" required
                placeholder="e.g. Rodriguez Vulcanizing & Auto Repair"
                class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
        </div>
        <div class="col-span-2">
            <label class="block text-sm font-medium text-steel-700 mb-1">Address *</label>
            <input type="text" name="address" value="{{ old('address', $s?->address) }}" required
                placeholder="Street address"
                class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-steel-700 mb-1">City *</label>
            <input type="text" name="city" value="{{ old('city', $s?->city) }}" required
                placeholder="e.g. Zamboanga City"
                class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-steel-700 mb-1">Phone *</label>
            <input type="tel" name="phone" value="{{ old('phone', $s?->phone) }}" required
                class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-steel-700 mb-1">Shop Email</label>
            <input type="email" name="email" value="{{ old('email', $s?->email) }}"
                class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-steel-700 mb-1">TIN / Tax ID</label>
            <input type="text" name="tax_id" value="{{ old('tax_id', $s?->tax_id) }}"
                placeholder="Printed on receipts"
                class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-steel-700 mb-1">VAT Rate (%)</label>
            <input type="number" name="tax_rate" value="{{ old('tax_rate', $s?->tax_rate ?? 12) }}" step="0.01" min="0" max="100"
                class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
        </div>
        <div class="col-span-2">
            <label class="block text-sm font-medium text-steel-700 mb-1">Description</label>
            <textarea name="description" rows="2"
                placeholder="Brief description of your shop and services"
                class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">{{ old('description', $s?->description) }}</textarea>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl border border-steel-200 p-6 space-y-4">
    <h3 class="font-semibold text-steel-700 text-sm uppercase tracking-wide">🏠 Home Service</h3>
    <label class="flex items-center gap-3 cursor-pointer">
        <div class="relative">
            <input type="checkbox" name="offers_home_service" value="1" id="homeToggle"
                {{ old('offers_home_service', $s?->offers_home_service) ? 'checked' : '' }}
                class="sr-only peer">
            <div class="w-11 h-6 bg-steel-200 peer-checked:bg-brand-500 rounded-full transition-colors"></div>
            <div class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full transition-transform peer-checked:translate-x-5 shadow"></div>
        </div>
        <div>
            <div class="font-medium text-sm">Offer Home Service</div>
            <div class="text-xs text-steel-400">Customers can request service at their location</div>
        </div>
    </label>
    <div id="homeServiceRadius" class="{{ old('offers_home_service', $s?->offers_home_service) ? '' : 'hidden' }}">
        <label class="block text-sm font-medium text-steel-700 mb-1">Service Radius (km)</label>
        <input type="number" name="home_service_radius_km" step="0.5" min="1"
            value="{{ old('home_service_radius_km', $s?->home_service_radius_km ?? 10) }}"
            class="w-40 border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
    </div>
</div>

@push('scripts')
<script>
    const toggle = document.getElementById('homeToggle');
    const radiusDiv = document.getElementById('homeServiceRadius');
    toggle.addEventListener('change', () => radiusDiv.classList.toggle('hidden', !toggle.checked));
</script>
@endpush
