{{-- resources/views/customers/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Customers')
@section('page-title', 'Customers')
@section('page-actions')
    <a href="{{ route('customers.create') }}" class="bg-brand-500 hover:bg-brand-600 text-white px-4 py-2 rounded-lg text-sm font-medium">+ Add Customer</a>
@endsection

@section('content')
<div class="bg-white rounded-xl border border-steel-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-steel-50 border-b border-steel-200">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-steel-600">Customer</th>
                    <th class="text-left px-5 py-3 font-semibold text-steel-600">Contact</th>
                    <th class="text-left px-5 py-3 font-semibold text-steel-600">Vehicle</th>
                    <th class="text-center px-5 py-3 font-semibold text-steel-600">Bookings</th>
                    <th class="text-center px-5 py-3 font-semibold text-steel-600">Invoices</th>
                    <th class="text-left px-5 py-3 font-semibold text-steel-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-steel-100">
                @forelse($customers as $customer)
                <tr class="hover:bg-steel-50 transition-colors">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-brand-100 rounded-full flex items-center justify-center text-sm font-bold text-brand-600">
                                {{ strtoupper(substr($customer->name, 0, 1)) }}
                            </div>
                            <div class="font-medium">{{ $customer->name }}</div>
                        </div>
                    </td>
                    <td class="px-5 py-3">
                        <div>{{ $customer->phone }}</div>
                        @if($customer->email) <div class="text-xs text-steel-400">{{ $customer->email }}</div> @endif
                    </td>
                    <td class="px-5 py-3">
                        @if($customer->vehicleLabel())
                            <div class="text-sm">{{ $customer->vehicleLabel() }}</div>
                            @if($customer->vehicle_plate)
                                <span class="inline-block bg-yellow-100 border border-yellow-200 text-yellow-800 font-mono text-xs font-bold px-1.5 py-0.5 rounded mt-0.5">{{ $customer->vehicle_plate }}</span>
                            @endif
                        @else
                            <span class="text-steel-300">—</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-center">
                        <span class="inline-flex items-center justify-center w-7 h-7 bg-blue-50 text-blue-700 rounded-full text-xs font-bold">{{ $customer->bookings_count }}</span>
                    </td>
                    <td class="px-5 py-3 text-center">
                        <span class="inline-flex items-center justify-center w-7 h-7 bg-green-50 text-green-700 rounded-full text-xs font-bold">{{ $customer->invoices_count }}</span>
                    </td>
                    <td class="px-5 py-3">
                        <div class="flex gap-2">
                            <a href="{{ route('customers.show', $customer) }}" class="text-brand-500 hover:underline text-xs">View</a>
                            <a href="{{ route('customers.edit', $customer) }}" class="text-steel-500 hover:underline text-xs">Edit</a>
                            <a href="{{ route('bookings.create') }}?customer_id={{ $customer->id }}" class="text-green-500 hover:underline text-xs">+ Book</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-12 text-center text-steel-400">
                        No customers yet. <a href="{{ route('customers.create') }}" class="text-brand-500 hover:underline">Add your first customer →</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 border-t border-steel-100">{{ $customers->links() }}</div>
</div>
@endsection
