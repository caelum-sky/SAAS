{{-- resources/views/profile/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'My Profile')
@section('page-title', 'My Profile')

@section('content')
<div class="max-w-2xl space-y-6">

    {{-- Profile Info --}}
    <div class="bg-white rounded-xl border border-steel-200 p-6">
        <h3 class="font-semibold text-steel-700 mb-4">Account Information</h3>

        @if(session('profile_success'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 text-sm mb-4">
            ✅ {{ session('profile_success') }}
        </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-steel-700 mb-1">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required
                        class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-steel-700 mb-1">Email Address *</label>
                    <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                        class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    @if(!auth()->user()->hasVerifiedEmail())
                    <p class="text-yellow-600 text-xs mt-1">⚠️ Email not verified.
                        <a href="{{ route('verification.notice') }}" class="underline">Verify now</a>
                    </p>
                    @endif
                </div>
                <div>
                    <label class="block text-sm font-medium text-steel-700 mb-1">Phone</label>
                    <input type="tel" name="phone" value="{{ old('phone', auth()->user()->phone) }}"
                        class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit"
                    class="px-6 py-2.5 bg-brand-500 hover:bg-brand-600 text-white text-sm font-medium rounded-lg transition-colors">
                    Save Profile
                </button>
            </div>
        </form>
    </div>

    {{-- Change Password --}}
    <div class="bg-white rounded-xl border border-steel-200 p-6">
        <h3 class="font-semibold text-steel-700 mb-4">Change Password</h3>

        @if(session('password_success'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 text-sm mb-4">
            ✅ {{ session('password_success') }}
        </div>
        @endif

        <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Current Password *</label>
                <input type="password" name="current_password" required
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                @error('current_password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">New Password *</label>
                <input type="password" name="password" required
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-steel-700 mb-1">Confirm New Password *</label>
                <input type="password" name="password_confirmation" required
                    class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>

            <div class="flex justify-end">
                <button type="submit"
                    class="px-6 py-2.5 bg-steel-700 hover:bg-steel-800 text-white text-sm font-medium rounded-lg transition-colors">
                    Update Password
                </button>
            </div>
        </form>
    </div>

    {{-- Shop Quick Link --}}
    @if(auth()->user()->shop)
    <div class="bg-white rounded-xl border border-steel-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="font-semibold text-steel-700">Shop Settings</h3>
                <p class="text-sm text-steel-400 mt-0.5">{{ auth()->user()->shop->name }}</p>
            </div>
            <a href="{{ route('shops.edit') }}"
               class="bg-brand-500 hover:bg-brand-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                Edit Shop →
            </a>
        </div>
    </div>
    @endif

    {{-- Delete Account --}}
    <div class="bg-white rounded-xl border border-red-100 p-6">
        <h3 class="font-semibold text-red-700 mb-2">Danger Zone</h3>
        <p class="text-sm text-steel-500 mb-4">Permanently delete your account and all associated data.</p>
        <form method="POST" action="{{ route('profile.destroy') }}"
              onsubmit="return confirm('Are you sure? This cannot be undone.')">
            @csrf @method('DELETE')
            <div class="mb-3">
                <input type="password" name="password" required placeholder="Enter your password to confirm"
                    class="w-full border border-red-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <button type="submit"
                class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white text-sm font-medium rounded-lg transition-colors">
                Delete My Account
            </button>
        </form>
    </div>

</div>
@endsection
