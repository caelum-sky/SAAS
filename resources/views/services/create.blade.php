{{-- resources/views/services/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Add Service')
@section('page-title', 'Add Service')

@section('content')
<form method="POST" action="{{ route('services.store') }}" class="max-w-2xl space-y-6">
    @csrf

    {{-- Presets --}}
    @php
        $defaultServices = [
            ['name' => 'Tire Mounting', 'price' => 150, 'labor' => 50, 'cat' => 'Tire Services', 'duration' => 30],
            ['name' => 'Tire Balancing', 'price' => 120, 'labor' => 50, 'cat' => 'Tire Services', 'duration' => 20],
            ['name' => 'Tire Patching (Tubeless)', 'price' => 100, 'labor' => 50, 'cat' => 'Tire Services', 'duration' => 15],
            ['name' => 'Tire Patching (Tube Type)', 'price' => 80, 'labor' => 30, 'cat' => 'Tire Services', 'duration' => 20],
            ['name' => 'Tire Replacement', 'price' => 200, 'labor' => 80, 'cat' => 'Tire Services', 'duration' => 45],
            ['name' => 'Tire Rotation', 'price' => 150, 'labor' => 50, 'cat' => 'Tire Services', 'duration' => 30],
            ['name' => 'Oil Change', 'price' => 250, 'labor' => 100, 'cat' => 'Automotive Repair', 'duration' => 30],
            ['name' => 'Brake Inspection', 'price' => 150, 'labor' => 100, 'cat' => 'Automotive Repair', 'duration' => 30],
            ['name' => 'Battery Check & Replacement', 'price' => 200, 'labor' => 80, 'cat' => 'Automotive Repair', 'duration' => 20],
            ['name' => 'Engine Diagnostics (OBD Scan)', 'price' => 350, 'labor' => 150, 'cat' => 'Vehicle Diagnostics', 'duration' => 45],
            ['name' => 'Electrical System Check', 'price' => 300, 'labor' => 150, 'cat' => 'Vehicle Diagnostics', 'duration' => 40],
            ['name' => 'Home Tire Repair', 'price' => 200, 'labor' => 100, 'cat' => 'Home Services', 'duration' => 45, 'home' => true],
        ];
    @endphp
    <div class="bg-blue-50 border border-blue-100 rounded-xl p-4">
        <div class="text-xs font-semibold text-blue-700 mb-2">Quick Add Common Services</div>
        <div class="flex flex-wrap gap-2">
            @foreach($defaultServices as $preset)
            <button type="button"
                onclick="fillPreset('{{ addslashes($preset['name']) }}', {{ $preset['price'] }}, {{ $preset['labor'] }}, {{ $preset['duration'] }}, '{{ $preset['cat'] }}')"
                class="text-xs bg-white border border-blue-200 hover:border-blue-400 text-blue-700 px-2.5 py-1 rounded-lg transition-colors">
                {{ $preset['name'] }}
            </button>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-xl border border-steel-200 p-6 space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Category *</label>
                <select name="category_id" id="catSelect" required
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                    <option value="">Select…</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" data-name="{{ $cat->name }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->icon }} {{ $cat->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Service Name *</label>
                <input type="text" name="name" id="nameField" value="{{ old('name') }}" required
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Price (₱) *</label>
                <input type="number" name="price" id="priceField" value="{{ old('price', 0) }}" step="0.01" min="0" required
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                <p class="text-xs text-steel-400 mt-1">Parts/materials cost</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Labor Cost (₱)</label>
                <input type="number" name="labor_cost" id="laborField" value="{{ old('labor_cost', 0) }}" step="0.01" min="0"
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                <p class="text-xs text-steel-400 mt-1">Shown separately on invoices</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Duration (minutes)</label>
                <input type="number" name="duration_minutes" id="durationField" value="{{ old('duration_minutes', 30) }}" min="1"
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>

            <div class="flex items-center gap-3 pt-5">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="available_for_home_service" value="1" id="homeCheck"
                        {{ old('available_for_home_service') ? 'checked' : '' }}
                        class="rounded text-brand-500 focus:ring-brand-500">
                    <span class="text-sm font-medium text-steel-700">🏠 Available for Home Service</span>
                </label>
            </div>

            <div class="col-span-2">
                <label class="block text-sm font-medium text-steel-700 mb-1">Description</label>
                <textarea name="description" rows="2"
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500"
                    placeholder="Optional short description shown to customers">{{ old('description') }}</textarea>
            </div>
        </div>
    </div>

    <div class="flex justify-end gap-3">
        <a href="{{ route('services.index') }}" class="px-5 py-2.5 text-sm border border-steel-200 rounded-lg hover:bg-steel-50">Cancel</a>
        <button type="submit" class="px-6 py-2.5 bg-brand-500 hover:bg-brand-600 text-white text-sm font-medium rounded-lg">Add Service</button>
    </div>
</form>

@push('scripts')
<script>
const catOptions = document.getElementById('catSelect').options;

function fillPreset(name, price, labor, duration, catName) {
    document.getElementById('nameField').value    = name;
    document.getElementById('priceField').value   = price;
    document.getElementById('laborField').value   = labor;
    document.getElementById('durationField').value = duration;
    // Match category by name
    for (let opt of catOptions) {
        if (opt.dataset.name && opt.dataset.name.toLowerCase().includes(catName.toLowerCase().split(' ')[0])) {
            opt.selected = true; break;
        }
    }
}
</script>
@endpush
@endsection
