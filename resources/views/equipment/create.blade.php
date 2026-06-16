{{-- resources/views/equipment/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Add Equipment')
@section('page-title', 'Add Equipment / Tool')

@section('content')
<form method="POST" action="{{ route('equipment.store') }}" class="max-w-2xl space-y-6">
    @csrf

    {{-- Pre-filled defaults for quick add --}}
    @php
        $presets = [
            'Tire Changer'        => ['category' => 'tire',     'brand' => ''],
            'Wheel Balancer'      => ['category' => 'tire',     'brand' => ''],
            'Air Compressor'      => ['category' => 'pneumatic','brand' => ''],
            'Vulcanizing Heat Press' => ['category' => 'tire',  'brand' => ''],
            'Tire Spreader'       => ['category' => 'tire',     'brand' => ''],
            'Vehicle Lift (2-post)' => ['category' => 'lift',   'brand' => ''],
            'Hydraulic Floor Jack' => ['category' => 'lift',    'brand' => ''],
            'Diagnostic Scanner'  => ['category' => 'diagnostic','brand' => ''],
            'Air Impact Wrench'   => ['category' => 'pneumatic','brand' => ''],
            'Master Hand Tool Set'=> ['category' => 'hand_tool','brand' => ''],
        ];
    @endphp
    <div class="bg-blue-50 border border-blue-100 rounded-xl p-4">
        <div class="text-xs font-semibold text-blue-700 mb-2">Quick Add Common Items</div>
        <div class="flex flex-wrap gap-2">
            @foreach($presets as $name => $data)
            <button type="button" onclick="quickFill('{{ $name }}', '{{ $data['category'] }}')"
                class="text-xs bg-white border border-blue-200 hover:border-blue-400 text-blue-700 px-2.5 py-1 rounded-lg transition-colors">
                {{ $name }}
            </button>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-xl border border-steel-200 p-6 space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <div class="col-span-2">
                <label class="block text-sm font-medium text-steel-700 mb-1">Equipment Name *</label>
                <input type="text" name="name" id="nameField" value="{{ old('name') }}" required
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Category *</label>
                <select name="category" id="categoryField" required
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                    <option value="">Select…</option>
                    <option value="tire" {{ old('category') === 'tire' ? 'selected' : '' }}>🚗 Vulcanizing / Tire</option>
                    <option value="lift" {{ old('category') === 'lift' ? 'selected' : '' }}>🔩 Lifts & Jacks</option>
                    <option value="diagnostic" {{ old('category') === 'diagnostic' ? 'selected' : '' }}>💻 Diagnostic</option>
                    <option value="hand_tool" {{ old('category') === 'hand_tool' ? 'selected' : '' }}>🔨 Hand Tools</option>
                    <option value="pneumatic" {{ old('category') === 'pneumatic' ? 'selected' : '' }}>💨 Pneumatic Tools</option>
                    <option value="safety" {{ old('category') === 'safety' ? 'selected' : '' }}>🦺 Safety Gear</option>
                    <option value="fluid" {{ old('category') === 'fluid' ? 'selected' : '' }}>🛢️ Fluid Equipment</option>
                    <option value="other" {{ old('category') === 'other' ? 'selected' : '' }}>⚙️ Other</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Condition *</label>
                <select name="condition" required
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                    <option value="good">Good</option>
                    <option value="fair">Fair</option>
                    <option value="needs_repair">Needs Repair</option>
                    <option value="out_of_service">Out of Service</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Brand</label>
                <input type="text" name="brand" value="{{ old('brand') }}" placeholder="e.g. Coats, Snap-on"
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Model Number</label>
                <input type="text" name="model_number" value="{{ old('model_number') }}"
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Quantity *</label>
                <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" required
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Usage Fee per Service (₱)</label>
                <input type="number" name="unit_cost" value="{{ old('unit_cost', 0) }}" step="0.01" min="0"
                    placeholder="0.00"
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                <p class="text-xs text-steel-400 mt-1">Amount charged per use on invoices</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Date Purchased</label>
                <input type="date" name="purchased_at" value="{{ old('purchased_at') }}"
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Next Maintenance Date</label>
                <input type="date" name="next_maintenance_at" value="{{ old('next_maintenance_at') }}"
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>

            <div class="col-span-2">
                <label class="block text-sm font-medium text-steel-700 mb-1">Notes</label>
                <textarea name="notes" rows="2"
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500"
                    placeholder="Serial number, storage location, etc.">{{ old('notes') }}</textarea>
            </div>
        </div>
    </div>

    <div class="flex justify-end gap-3">
        <a href="{{ route('equipment.index') }}" class="px-5 py-2.5 text-sm border border-steel-200 rounded-lg hover:bg-steel-50">Cancel</a>
        <button type="submit" class="px-6 py-2.5 bg-brand-500 hover:bg-brand-600 text-white text-sm font-medium rounded-lg transition-colors">Add Equipment</button>
    </div>
</form>

@push('scripts')
<script>
function quickFill(name, category) {
    document.getElementById('nameField').value = name;
    document.getElementById('categoryField').value = category;
}
</script>
@endpush
@endsection
