{{-- resources/views/shops/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Shop Settings')
@section('page-title', 'Shop Settings')

@section('content')
@php $shop = auth()->user()->shop; @endphp
<div class="max-w-2xl">
    <form method="POST" action="{{ route('shops.update') }}" class="space-y-6">
        @csrf @method('PUT')
        @include('shops._form')

        {{-- Public booking link --}}
        @if($shop->offers_home_service)
        <div class="bg-white rounded-xl border border-steel-200 p-6">
            <h3 class="font-semibold text-steel-700 text-sm uppercase tracking-wide mb-3">🔗 Public Home Service Link</h3>
            <p class="text-sm text-steel-500 mb-3">Share this link with customers so they can submit home service requests without logging in.</p>
            <div class="flex items-center gap-2">
                <input type="text" readonly value="{{ route('home-service.public', $shop->slug) }}"
                    class="flex-1 border border-steel-200 rounded-lg px-3 py-2 text-xs bg-steel-50 font-mono text-steel-600"
                    onclick="this.select()">
                <a href="{{ route('home-service.public', $shop->slug) }}" target="_blank"
                   class="border border-steel-200 hover:bg-steel-50 px-3 py-2 rounded-lg text-xs font-medium transition-colors">
                    Open ↗
                </a>
            </div>
        </div>
        @endif

        <div class="flex justify-end gap-3">
            <a href="{{ route('dashboard') }}" class="px-5 py-2.5 text-sm border border-steel-200 rounded-lg hover:bg-steel-50">Cancel</a>
            <button type="submit" class="px-6 py-2.5 bg-brand-500 hover:bg-brand-600 text-white text-sm font-medium rounded-lg">Save Settings</button>
        </div>
    </form>
</div>
@endsection
