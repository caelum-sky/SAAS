{{-- resources/views/equipment/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Edit Equipment')
@section('page-title', 'Edit — ' . $equipment->name)

@section('content')
<form method="POST" action="{{ route('equipment.update', $equipment) }}" class="max-w-2xl space-y-6">
    @csrf @method('PUT')
    <div class="bg-white rounded-xl border border-steel-200 p-6 space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <div class="col-span-2">
                <label class="block text-sm font-medium text-steel-700 mb-1">Equipment Name *</label>
                <input type="text" name="name" value="{{ old('name', $equipment->name) }}" required
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Category *</label>
                <select name="category" required
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                    @foreach(['tire' => '🚗 Vulcanizing/Tire','lift' => '🔩 Lifts & Jacks','diagnostic' => '💻 Diagnostic','hand_tool' => '🔨 Hand Tools','pneumatic' => '💨 Pneumatic','safety' => '🦺 Safety','fluid' => '🛢️ Fluid','other' => '⚙️ Other'] as $val => $label)
                    <option value="{{ $val }}" {{ $equipment->category === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Condition *</label>
                <select name="condition" required
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                    @foreach(['good' => 'Good','fair' => 'Fair','needs_repair' => 'Needs Repair','out_of_service' => 'Out of Service'] as $val => $label)
                    <option value="{{ $val }}" {{ $equipment->condition === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Brand</label>
                <input type="text" name="brand" value="{{ old('brand', $equipment->brand) }}"
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Quantity</label>
                <input type="number" name="quantity" value="{{ old('quantity', $equipment->quantity) }}" min="1" required
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Usage Fee (₱)</label>
                <input type="number" name="unit_cost" value="{{ old('unit_cost', $equipment->unit_cost) }}" step="0.01" min="0"
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Last Maintained</label>
                <input type="date" name="last_maintained_at" value="{{ old('last_maintained_at', $equipment->last_maintained_at?->format('Y-m-d')) }}"
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Next Maintenance</label>
                <input type="date" name="next_maintenance_at" value="{{ old('next_maintenance_at', $equipment->next_maintenance_at?->format('Y-m-d')) }}"
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>
            <div class="flex items-center gap-2 pt-5">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1"
                        {{ $equipment->is_active ? 'checked' : '' }}
                        class="rounded text-brand-500">
                    <span class="text-sm font-medium text-steel-700">Active / In Service</span>
                </label>
            </div>
            <div class="col-span-2">
                <label class="block text-sm font-medium text-steel-700 mb-1">Notes</label>
                <textarea name="notes" rows="2"
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">{{ old('notes', $equipment->notes) }}</textarea>
            </div>
        </div>
    </div>
    <div class="flex justify-between">
        <form method="POST" action="{{ route('equipment.destroy', $equipment) }}" onsubmit="return confirm('Remove this equipment?')">
            @csrf @method('DELETE')
            <button type="submit" class="px-4 py-2.5 text-sm text-red-500 border border-red-200 rounded-lg hover:bg-red-50">Delete</button>
        </form>
        <div class="flex gap-3">
            <a href="{{ route('equipment.index') }}" class="px-5 py-2.5 text-sm border border-steel-200 rounded-lg hover:bg-steel-50">Cancel</a>
            <button type="submit" class="px-6 py-2.5 bg-brand-500 hover:bg-brand-600 text-white text-sm font-medium rounded-lg">Save Changes</button>
        </div>
    </div>
</form>
@endsection
