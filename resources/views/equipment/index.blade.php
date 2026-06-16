{{-- resources/views/equipment/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Equipment & Tools')
@section('page-title', 'Equipment & Tools')

@section('page-actions')
    <a href="{{ route('equipment.create') }}"
       class="bg-brand-500 hover:bg-brand-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
        + Add Equipment
    </a>
@endsection

@section('content')
@php
    $categoryConfig = [
        'tire'       => ['icon' => '🚗', 'label' => 'Vulcanizing / Tire'],
        'lift'       => ['icon' => '🔩', 'label' => 'Lifts & Jacks'],
        'diagnostic' => ['icon' => '💻', 'label' => 'Diagnostic'],
        'hand_tool'  => ['icon' => '🔨', 'label' => 'Hand Tools'],
        'pneumatic'  => ['icon' => '💨', 'label' => 'Pneumatic Tools'],
        'safety'     => ['icon' => '🦺', 'label' => 'Safety Gear'],
        'fluid'      => ['icon' => '🛢️', 'label' => 'Fluid Equipment'],
        'other'      => ['icon' => '⚙️', 'label' => 'Other'],
    ];
    $grouped = $equipment->groupBy('category');
@endphp

@if($equipment->isEmpty())
<div class="text-center py-20">
    <div class="text-5xl mb-4">🛠️</div>
    <p class="text-steel-500 font-medium text-lg">No equipment added yet</p>
    <p class="text-steel-400 text-sm mt-1 mb-4">Add your vulcanizing tools, lifts, and diagnostic equipment</p>
    <a href="{{ route('equipment.create') }}"
       class="inline-block bg-brand-500 hover:bg-brand-600 text-white px-5 py-2.5 rounded-lg text-sm font-medium transition-colors">
        Add First Equipment
    </a>
</div>
@else

@foreach($categoryConfig as $key => $cat)
    @if(isset($grouped[$key]) && $grouped[$key]->count())
    <div class="mb-8">
        <div class="flex items-center gap-2 mb-3">
            <span class="text-xl">{{ $cat['icon'] }}</span>
            <h3 class="font-semibold text-steel-700">{{ $cat['label'] }}</h3>
            <span class="text-xs bg-steel-100 text-steel-500 px-2 py-0.5 rounded-full">
                {{ $grouped[$key]->count() }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">
            @foreach($grouped[$key] as $eq)
            <div class="bg-white border border-steel-200 rounded-xl p-4 {{ !$eq->is_active ? 'opacity-50' : '' }}">
                <div class="flex justify-between items-start mb-2">
                    <div class="flex-1 min-w-0 mr-2">
                        <div class="font-semibold text-sm text-steel-800 truncate">{{ $eq->name }}</div>
                        @if($eq->brand)
                        <div class="text-xs text-steel-400 mt-0.5">
                            {{ $eq->brand }}{{ $eq->model_number ? ' · ' . $eq->model_number : '' }}
                        </div>
                        @endif
                    </div>
                    @php
                        $condColors = [
                            'good'           => 'bg-green-100 text-green-700',
                            'fair'           => 'bg-yellow-100 text-yellow-700',
                            'needs_repair'   => 'bg-orange-100 text-orange-700',
                            'out_of_service' => 'bg-red-100 text-red-700',
                        ];
                        $condClass = $condColors[$eq->condition] ?? 'bg-gray-100 text-gray-700';
                    @endphp
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $condClass }} flex-shrink-0">
                        {{ ucwords(str_replace('_', ' ', $eq->condition)) }}
                    </span>
                </div>

                <div class="flex justify-between text-xs text-steel-500 mb-3">
                    <span>Qty: <strong class="text-steel-700">{{ $eq->quantity }}</strong></span>
                    @if($eq->unit_cost > 0)
                    <span>Usage: <strong class="text-brand-600">₱{{ number_format($eq->unit_cost, 2) }}</strong></span>
                    @endif
                    @if(!$eq->is_active)
                    <span class="text-red-500 font-medium">Inactive</span>
                    @endif
                </div>

                @if($eq->next_maintenance_at && $eq->next_maintenance_at->isPast())
                <div class="text-xs text-red-600 bg-red-50 border border-red-100 rounded px-2 py-1.5 mb-2">
                    ⚠️ Maintenance overdue · {{ $eq->next_maintenance_at->format('M d, Y') }}
                </div>
                @elseif($eq->next_maintenance_at && $eq->next_maintenance_at->diffInDays(now()) < 7)
                <div class="text-xs text-orange-600 bg-orange-50 border border-orange-100 rounded px-2 py-1.5 mb-2">
                    🔔 Maintenance due {{ $eq->next_maintenance_at->diffForHumans() }}
                </div>
                @endif

                <div class="flex items-center gap-3 pt-2 border-t border-steel-100">
                    <a href="{{ route('equipment.edit', $eq) }}"
                       class="text-xs text-brand-500 hover:underline font-medium">Edit</a>
                    <form method="POST" action="{{ route('equipment.destroy', $eq) }}" class="inline"
                          onsubmit="return confirm('Remove {{ addslashes($eq->name) }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs text-red-400 hover:text-red-600 hover:underline">
                            Remove
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
@endforeach

@endif
@endsection
