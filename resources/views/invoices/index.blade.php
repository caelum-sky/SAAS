{{-- resources/views/invoices/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Invoices & Receipts')
@section('page-title', 'Invoices & Receipts')
@section('page-actions')
    <a href="{{ route('invoices.create') }}" class="bg-brand-500 hover:bg-brand-600 text-white px-4 py-2 rounded-lg text-sm font-medium">+ New Invoice</a>
@endsection

@section('content')
<div class="bg-white rounded-xl border border-steel-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-steel-50 border-b border-steel-200">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-steel-600">Invoice #</th>
                    <th class="text-left px-5 py-3 font-semibold text-steel-600">Customer</th>
                    <th class="text-left px-5 py-3 font-semibold text-steel-600">Issued</th>
                    <th class="text-left px-5 py-3 font-semibold text-steel-600">Status</th>
                    <th class="text-right px-5 py-3 font-semibold text-steel-600">Total</th>
                    <th class="text-left px-5 py-3 font-semibold text-steel-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-steel-100">
                @forelse($invoices as $invoice)
                <tr class="hover:bg-steel-50 transition-colors">
                    <td class="px-5 py-3 font-mono text-xs font-semibold text-steel-700">{{ $invoice->invoice_number }}</td>
                    <td class="px-5 py-3 font-medium">{{ $invoice->customer->name }}</td>
                    <td class="px-5 py-3 text-steel-500">{{ $invoice->issued_at?->format('M d, Y') ?? '—' }}</td>
                    <td class="px-5 py-3">
                        @if($invoice->status === 'paid') <span class="badge-green">Paid</span>
                        @elseif($invoice->status === 'issued') <span class="badge-yellow">Unpaid</span>
                        @elseif($invoice->status === 'cancelled') <span class="badge-red">Cancelled</span>
                        @else <span class="badge-gray">{{ ucfirst($invoice->status) }}</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-right font-semibold">₱{{ number_format($invoice->total_amount, 2) }}</td>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('invoices.show', $invoice) }}" class="text-brand-500 hover:underline text-xs">View</a>
                            <a href="{{ route('invoices.pdf', $invoice) }}" class="text-steel-500 hover:underline text-xs">PDF</a>
                            <a href="{{ route('invoices.receipt', $invoice) }}" target="_blank" class="text-steel-500 hover:underline text-xs">Print</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-12 text-center text-steel-400">No invoices yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-5 py-4 border-t border-steel-100">{{ $invoices->links() }}</div>
</div>
@endsection
