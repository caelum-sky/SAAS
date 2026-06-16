{{-- resources/views/shops/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Setup Your Shop')
@section('page-title', 'Setup Your Shop')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-orange-50 border border-orange-200 rounded-xl p-5 mb-6 flex gap-4">
        <div class="text-3xl">🏪</div>
        <div>
            <div class="font-semibold text-orange-800">Welcome to VulcanizingPro!</div>
            <div class="text-sm text-orange-700 mt-0.5">Set up your shop to start managing bookings, services, and invoices.</div>
        </div>
    </div>
    <form method="POST" action="{{ route('shops.store') }}" class="space-y-6">
        @csrf
        @include('shops._form')
        <div class="flex justify-end">
            <button type="submit" class="px-8 py-3 bg-brand-500 hover:bg-brand-600 text-white font-semibold rounded-lg transition-colors">
                Create My Shop →
            </button>
        </div>
    </form>
</div>
@endsection
