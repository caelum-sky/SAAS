{{-- resources/views/services/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Services')
@section('page-title', 'Service Catalog')
@section('page-actions')
    <a href="{{ route('services.create') }}" class="bg-brand-500 hover:bg-brand-600 text-white px-4 py-2 rounded-lg text-sm font-medium">+ Add Service</a>
@endsection

@section('content')
@foreach($categories as $category)
<div class="mb-6 bg-white rounded-xl border border-steel-200">
    <div class="flex items-center gap-3 px-6 py-4 border-b border-steel-100">
        <span class="text-xl">{{ $category->icon }}</span>
        <h3 class="font-semibold text-steel-700">{{ $category->name }}</h3>
        <span class="text-xs text-steel-400">({{ $category->services->count() }} services)</span>
    </div>
    @if($category->services->isEmpty())
    <div class="px-6 py-4 text-sm text-steel-400">No services in this category yet.</div>
    @else
    <table class="w-full text-sm">
        <thead class="bg-steel-50">
            <tr>
                <th class="text-left px-6 py-2 font-medium text-steel-500">Service</th>
                <th class="text-right px-4 py-2 font-medium text-steel-500">Price</th>
                <th class="text-right px-4 py-2 font-medium text-steel-500">Labor</th>
                <th class="text-right px-4 py-2 font-medium text-steel-500">Duration</th>
                <th class="text-left px-4 py-2 font-medium text-steel-500">Home?</th>
                <th class="text-left px-6 py-2 font-medium text-steel-500">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-steel-100">
            @foreach($category->services as $service)
            <tr class="hover:bg-steel-50 {{ !$service->is_active ? 'opacity-50' : '' }}">
                <td class="px-6 py-3">
                    <div class="font-medium">{{ $service->name }}</div>
                    @if($service->description) <div class="text-xs text-steel-400">{{ $service->description }}</div> @endif
                </td>
                <td class="px-4 py-3 text-right font-semibold text-brand-600">₱{{ number_format($service->price, 2) }}</td>
                <td class="px-4 py-3 text-right text-steel-500">₱{{ number_format($service->labor_cost, 2) }}</td>
                <td class="px-4 py-3 text-right text-steel-500">{{ $service->duration_minutes }}min</td>
                <td class="px-4 py-3">
                    @if($service->available_for_home_service) <span class="badge-green">Yes</span>
                    @else <span class="badge-gray">No</span> @endif
                </td>
                <td class="px-6 py-3">
                    <div class="flex gap-2">
                        <a href="{{ route('services.edit', $service) }}" class="text-xs text-brand-500 hover:underline">Edit</a>
                        <form method="POST" action="{{ route('services.destroy', $service) }}" class="inline" onsubmit="return confirm('Delete this service?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-400 hover:underline">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endforeach

@if($categories->isEmpty())
<div class="text-center py-16 text-steel-400">
    <div class="text-4xl mb-3">⚙️</div>
    <p>No services yet. <a href="{{ route('services.create') }}" class="text-brand-500 hover:underline">Add your first service →</a></p>
</div>
@endif
@endsection
