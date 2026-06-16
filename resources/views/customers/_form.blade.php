{{-- resources/views/customers/_form.blade.php --}}
@php $c = $customer ?? null; @endphp

<div class="bg-white rounded-xl border border-steel-200 p-6 space-y-4">
    <h3 class="font-semibold text-steel-700 text-sm uppercase tracking-wide">Personal Info</h3>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-steel-700 mb-1">Full Name *</label>
            <input type="text" name="name" value="{{ old('name', $c?->name) }}" required
                class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-steel-700 mb-1">Phone Number *</label>
            <input type="tel" name="phone" value="{{ old('phone', $c?->phone) }}" required
                class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-steel-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', $c?->email) }}"
                class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-steel-700 mb-1">Address</label>
            <input type="text" name="address" value="{{ old('address', $c?->address) }}"
                class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
        </div>
    </div>
</div>

<div class="bg-white rounded-xl border border-steel-200 p-6 space-y-4">
    <h3 class="font-semibold text-steel-700 text-sm uppercase tracking-wide">🚗 Vehicle Information</h3>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-steel-700 mb-1">Make</label>
            <input type="text" name="vehicle_make" value="{{ old('vehicle_make', $c?->vehicle_make) }}"
                placeholder="e.g. Toyota, Honda, Mitsubishi"
                class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-steel-700 mb-1">Model</label>
            <input type="text" name="vehicle_model" value="{{ old('vehicle_model', $c?->vehicle_model) }}"
                placeholder="e.g. Fortuner, Civic, Montero"
                class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-steel-700 mb-1">Year</label>
            <input type="text" name="vehicle_year" value="{{ old('vehicle_year', $c?->vehicle_year) }}"
                placeholder="e.g. 2022"
                class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-steel-700 mb-1">Plate Number</label>
            <input type="text" name="vehicle_plate" value="{{ old('vehicle_plate', $c?->vehicle_plate) }}"
                placeholder="e.g. ABC 1234" style="text-transform:uppercase"
                class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-brand-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-steel-700 mb-1">Vehicle Type</label>
            <select name="vehicle_type"
                class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                <option value="">Select…</option>
                @foreach(['sedan','suv','motorcycle','truck','van','other'] as $type)
                <option value="{{ $type }}" {{ old('vehicle_type', $c?->vehicle_type) === $type ? 'selected' : '' }}>
                    {{ ucfirst($type) }}
                </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-steel-700 mb-1">Notes</label>
            <input type="text" name="notes" value="{{ old('notes', $c?->notes) }}"
                placeholder="Any special notes about this customer"
                class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
        </div>
    </div>
</div>
