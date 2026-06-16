{{-- resources/views/services/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Edit Service')
@section('page-title', 'Edit — ' . $service->name)

@section('content')
<form method="POST" action="{{ route('services.update', $service) }}" class="max-w-2xl space-y-6">
    @csrf @method('PUT')
    <div class="bg-white rounded-xl border border-steel-200 p-6 space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Category *</label>
                <select name="category_id" required
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $service->category_id == $cat->id ? 'selected' : '' }}>
                        {{ $cat->icon }} {{ $cat->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Service Name *</label>
                <input type="text" name="name" value="{{ old('name', $service->name) }}" required
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Price (₱) *</label>
                <input type="number" name="price" value="{{ old('price', $service->price) }}" step="0.01" min="0" required
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Labor Cost (₱)</label>
                <input type="number" name="labor_cost" value="{{ old('labor_cost', $service->labor_cost) }}" step="0.01" min="0"
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Duration (minutes)</label>
                <input type="number" name="duration_minutes" value="{{ old('duration_minutes', $service->duration_minutes) }}" min="1"
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>
            <div class="flex items-center gap-3 pt-5">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="available_for_home_service" value="1"
                        {{ $service->available_for_home_service ? 'checked' : '' }}
                        class="rounded text-brand-500">
                    <span class="text-sm font-medium text-steel-700">🏠 Home Service</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer ml-4">
                    <input type="checkbox" name="is_active" value="1"
                        {{ $service->is_active ? 'checked' : '' }}
                        class="rounded text-brand-500">
                    <span class="text-sm font-medium text-steel-700">Active</span>
                </label>
            </div>
            <div class="col-span-2">
                <label class="block text-sm font-medium text-steel-700 mb-1">Description</label>
                <textarea name="description" rows="2"
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">{{ old('description', $service->description) }}</textarea>
            </div>
        </div>
    </div>
    <div class="flex justify-end gap-3">
        <a href="{{ route('services.index') }}" class="px-5 py-2.5 text-sm border border-steel-200 rounded-lg hover:bg-steel-50">Cancel</a>
        <button type="submit" class="px-6 py-2.5 bg-brand-500 hover:bg-brand-600 text-white text-sm font-medium rounded-lg">Save Changes</button>
    </div>
</form>
@endsection
