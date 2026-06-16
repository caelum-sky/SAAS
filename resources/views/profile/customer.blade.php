{{-- resources/views/profile/customer.blade.php --}}
@extends('layouts.customer')

@section('title', 'My Profile')
@section('page-title', 'My Profile')
@section('page-subtitle', 'Manage your account, password, and vehicle information')

@section('content')

@php
    $user = auth()->user();
    $totalBookings = \App\Models\Booking::whereHas('customer', fn($q) => $q->where('user_id', $user->id))->count();
@endphp

{{-- Profile header card --}}
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden mb-6">

    {{-- Banner --}}
    <div class="h-28 bg-gradient-to-r from-orange-500 via-orange-400 to-amber-400 relative">
        <div class="absolute inset-0 opacity-10 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMjAiIGN5PSIyMCIgcj0iMTAiIGZpbGw9IndoaXRlIiBmaWxsLW9wYWNpdHk9Ii40Ii8+PC9zdmc+')]"></div>
    </div>

    <div class="px-6 pb-5">

        {{-- Avatar block — overlaps banner, name sits fully below --}}
        <div class="-mt-12 mb-4">

            {{-- Avatar with camera button --}}
            <div class="relative inline-block mb-3">
                <div class="w-24 h-24 bg-white rounded-2xl border-4 border-white shadow-lg flex items-center justify-center overflow-hidden">
                    @if($user->profile_photo_path)
                        <img id="avatarPreview"
                             src="{{ Storage::url($user->profile_photo_path) }}"
                             alt="Profile photo"
                             class="w-full h-full object-cover">
                        <span id="avatarInitial" class="hidden text-4xl font-black text-orange-500">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </span>
                    @else
                        <img id="avatarPreview" src="" alt="" class="hidden w-full h-full object-cover">
                        <span id="avatarInitial" class="text-4xl font-black text-orange-500">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </span>
                    @endif
                </div>

                {{-- Camera / upload trigger --}}
                <label for="photoInput"
                       class="absolute -bottom-1 -right-1 w-8 h-8 bg-orange-500 hover:bg-orange-600
                              text-white rounded-full flex items-center justify-center cursor-pointer
                              shadow-md transition-colors text-sm"
                       title="Change photo">📷</label>
                <input type="file" id="photoInput" accept="image/*"
                       class="sr-only" onchange="previewPhoto(this)">
            </div>

            {{-- Name / email / badges — fully visible below avatar --}}
            <div class="flex items-start justify-between gap-4 flex-wrap">
                <div>
                    <h2 class="text-xl font-bold text-slate-800">{{ $user->name }}</h2>
                    <p class="text-sm text-slate-400 mt-0.5">{{ $user->email }}</p>
                </div>
                <div class="flex items-center gap-2 flex-wrap mt-1">
                    <span class="bg-orange-50 border border-orange-100 text-orange-600 text-xs font-bold px-3 py-1.5 rounded-full">🚗 Customer</span>
                    @if($user->email_verified_at)
                        <span class="bg-green-50 border border-green-100 text-green-600 text-xs font-bold px-3 py-1.5 rounded-full">✅ Verified</span>
                    @else
                        <span class="bg-yellow-50 border border-yellow-100 text-yellow-600 text-xs font-bold px-3 py-1.5 rounded-full">⚠️ Unverified</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Upload-photo confirm bar (hidden until a file is chosen) --}}
        <form id="photoForm" method="POST" action="{{ route('profile.photo') }}"
              enctype="multipart/form-data" class="hidden mb-4">
            @csrf @method('PUT')
            <input type="file" name="profile_photo" id="photoFormInput" class="sr-only">
            <div class="flex items-center gap-3 bg-orange-50 border border-orange-100 rounded-xl px-4 py-3">
                <span class="text-sm text-orange-700 font-medium flex-1 truncate" id="photoFileName">No file selected</span>
                <button type="button" onclick="cancelPhoto()"
                        class="text-xs text-slate-400 hover:text-slate-600 transition-colors flex-shrink-0">✕ Cancel</button>
                <button type="submit"
                        class="bg-orange-500 hover:bg-orange-600 text-white text-xs font-bold px-4 py-2 rounded-lg transition-colors flex-shrink-0">
                    Upload Photo
                </button>
            </div>
        </form>

        {{-- Stats row --}}
        <div class="grid grid-cols-3 gap-3">
            <div class="bg-orange-50 border border-orange-100 rounded-xl p-3 text-center">
                <div class="text-2xl font-black text-orange-500">{{ $totalBookings }}</div>
                <div class="text-xs text-slate-400 mt-0.5 font-medium">Bookings</div>
            </div>
            <div class="bg-blue-50 border border-blue-100 rounded-xl p-3 text-center">
                <div class="text-sm font-bold text-blue-600">{{ $user->created_at->format('M Y') }}</div>
                <div class="text-xs text-slate-400 mt-0.5 font-medium">Member since</div>
            </div>
            <div class="bg-slate-50 border border-slate-100 rounded-xl p-3 text-center">
                <div class="text-sm font-bold text-slate-600">{{ $user->vehicleLabel() ?: '—' }}</div>
                <div class="text-xs text-slate-400 mt-0.5 font-medium">Vehicle</div>
            </div>
        </div>
    </div>
</div>

{{-- Tab bar --}}
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm mb-6 overflow-hidden">
    <div class="flex border-b border-slate-100">
        @foreach([
            ['id'=>'info',     'icon'=>'👤', 'label'=>'Personal Info'],
            ['id'=>'password', 'icon'=>'🔒', 'label'=>'Password'],
            ['id'=>'vehicle',  'icon'=>'🚗', 'label'=>'My Vehicle'],
            ['id'=>'danger',   'icon'=>'⚙️', 'label'=>'Account'],
        ] as $t)
        <button data-tab="{{ $t['id'] }}" onclick="switchTab('{{ $t['id'] }}')"
            class="tab-btn flex-1 flex items-center justify-center gap-2 py-3.5 text-sm font-medium
                   border-b-2 border-transparent text-slate-400 hover:text-slate-600 transition-colors">
            <span class="text-base">{{ $t['icon'] }}</span>
            <span class="hidden sm:inline">{{ $t['label'] }}</span>
        </button>
        @endforeach
    </div>

    {{-- ── Tab 1: Personal Info ──────────────────────────────── --}}
    <div id="tab-info" class="tab-panel p-6">
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4 max-w-lg">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm
                               focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition-all">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Email Address *</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm
                               focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition-all">
                    @if(!$user->hasVerifiedEmail())
                    <div class="mt-2 flex items-center gap-2 text-xs text-amber-600 bg-amber-50 border border-amber-100 rounded-lg px-3 py-2">
                        ⚠️ Email not verified.
                        <a href="{{ route('verification.notice') }}" class="underline font-semibold">Verify now →</a>
                    </div>
                    @endif
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Phone</label>
                    <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="09171234567"
                        class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm
                               focus:outline-none focus:ring-2 focus:ring-orange-400 transition-all">
                </div>
            </div>
            <button type="submit"
                class="bg-orange-500 hover:bg-orange-600 text-white font-semibold px-6 py-3
                       rounded-xl text-sm transition-colors shadow-md shadow-orange-200">
                Save Changes
            </button>
        </form>
    </div>

    {{-- ── Tab 2: Password ──────────────────────────────────── --}}
    <div id="tab-password" class="tab-panel hidden p-6">
        <div class="max-w-lg">
            <div class="bg-blue-50 border border-blue-100 rounded-xl px-4 py-3 text-xs text-blue-600 flex items-center gap-2 mb-5">
                <span class="text-lg">💡</span>
                Use at least 8 characters with a mix of letters, numbers, and symbols.
            </div>
            <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Current Password *</label>
                    <div class="relative">
                        <input type="password" name="current_password" id="pw_cur" required
                            class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm pr-12
                                   focus:outline-none focus:ring-2 focus:ring-orange-400 transition-all">
                        <button type="button" onclick="togglePw('pw_cur')"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-lg">👁</button>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">New Password *</label>
                    <div class="relative">
                        <input type="password" name="password" id="pw_new" required minlength="8"
                               oninput="checkStrength(this.value)"
                            class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm pr-12
                                   focus:outline-none focus:ring-2 focus:ring-orange-400 transition-all">
                        <button type="button" onclick="togglePw('pw_new')"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-lg">👁</button>
                    </div>
                    <div class="mt-2">
                        <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                            <div id="strengthBar" class="h-full rounded-full transition-all duration-300 w-0 bg-slate-300"></div>
                        </div>
                        <span id="strengthLabel" class="text-xs text-slate-400 mt-1 block"></span>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Confirm New Password *</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm
                               focus:outline-none focus:ring-2 focus:ring-orange-400 transition-all">
                </div>
                <button type="submit"
                    class="bg-slate-800 hover:bg-slate-900 text-white font-semibold px-6 py-3 rounded-xl text-sm transition-colors">
                    Update Password
                </button>
            </form>
        </div>
    </div>

    {{-- ── Tab 3: Vehicle ───────────────────────────────────── --}}
    <div id="tab-vehicle" class="tab-panel hidden p-6">
        <div class="max-w-lg">
            <p class="text-sm text-slate-400 mb-5">Save your vehicle so shops can prepare for your service in advance.</p>
            <form method="POST" action="{{ route('profile.vehicle') }}" class="space-y-4">
                @csrf @method('PUT')
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Make</label>
                        <input type="text" name="vehicle_make" value="{{ old('vehicle_make', $user->vehicle_make) }}" placeholder="Toyota"
                            class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-green-400 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Model</label>
                        <input type="text" name="vehicle_model" value="{{ old('vehicle_model', $user->vehicle_model) }}" placeholder="Fortuner"
                            class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-green-400 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Year</label>
                        <input type="text" name="vehicle_year" value="{{ old('vehicle_year', $user->vehicle_year) }}" placeholder="2022"
                            class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm
                                   focus:outline-none focus:ring-2 focus:ring-green-400 transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Plate Number</label>
                        <input type="text" name="vehicle_plate" value="{{ old('vehicle_plate', $user->vehicle_plate) }}"
                               placeholder="ABC 1234" style="text-transform:uppercase"
                            class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm font-mono
                                   focus:outline-none focus:ring-2 focus:ring-green-400 transition-all">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Vehicle Type</label>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach([
                            ['sedan',      '🚗', 'Sedan'],
                            ['suv',        '🚙', 'SUV'],
                            ['motorcycle', '🏍️', 'Motorcycle'],
                            ['truck',      '🚚', 'Truck'],
                            ['van',        '🚐', 'Van'],
                            ['other',      '🚘', 'Other'],
                        ] as $vt)
                        <label class="cursor-pointer">
                            <input type="radio" name="vehicle_type" value="{{ $vt[0] }}"
                                   class="sr-only peer"
                                   {{ ($user->vehicle_type ?? '') === $vt[0] ? 'checked' : '' }}>
                            <div class="border-2 border-slate-100 peer-checked:border-green-500 peer-checked:bg-green-50
                                        rounded-xl p-3 text-center transition-colors
                                        hover:border-green-200 hover:bg-green-50/50">
                                <div class="text-xl mb-0.5">{{ $vt[1] }}</div>
                                <div class="text-xs font-semibold text-slate-500">{{ $vt[2] }}</div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>
                <button type="submit"
                    class="bg-green-500 hover:bg-green-600 text-white font-semibold px-6 py-3
                           rounded-xl text-sm transition-colors shadow-md shadow-green-200">
                    Save Vehicle Info
                </button>
            </form>
        </div>
    </div>

    {{-- ── Tab 4: Account / Danger ─────────────────────────── --}}
    <div id="tab-danger" class="tab-panel hidden p-6">
        <div class="max-w-lg space-y-5">

            {{-- Sign out --}}
            <div class="bg-slate-50 border border-slate-100 rounded-2xl p-5 flex items-center justify-between gap-4">
                <div>
                    <div class="font-semibold text-slate-700 text-sm">Sign Out</div>
                    <div class="text-xs text-slate-400 mt-0.5">Log out of your current session.</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="bg-white border border-slate-200 hover:bg-slate-100
                                   text-slate-600 text-sm font-semibold px-4 py-2.5 rounded-xl transition-colors">
                        Sign Out
                    </button>
                </form>
            </div>

            {{-- Delete account --}}
            <div class="border-2 border-red-100 bg-red-50/40 rounded-2xl p-5">
                <div class="flex items-start gap-3 mb-4">
                    <span class="text-2xl mt-0.5">🗑️</span>
                    <div>
                        <div class="font-bold text-red-700 text-sm">Delete My Account</div>
                        <div class="text-xs text-red-400 mt-1">
                            Permanently removes your account and all your data. This action cannot be undone.
                        </div>
                    </div>
                </div>
                <form method="POST" action="{{ route('profile.destroy') }}"
                      onsubmit="return confirm('Are you absolutely sure? This cannot be undone.')">
                    @csrf @method('DELETE')
                    <input type="password" name="password" required
                           placeholder="Enter your password to confirm"
                        class="w-full border border-red-200 bg-white rounded-xl px-4 py-3 text-sm mb-3
                               focus:outline-none focus:ring-2 focus:ring-red-400 transition-all">
                    <button type="submit"
                        class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 rounded-xl text-sm transition-colors">
                        Permanently Delete Account
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>{{-- end tab container --}}

@push('scripts')
<script>
/* ─── Tab switching ──────────────────────────────────────────── */
const TABS = ['info', 'password', 'vehicle', 'danger'];

function switchTab(active) {
    TABS.forEach(t => {
        document.getElementById('tab-' + t).classList.toggle('hidden', t !== active);
        const btn = document.querySelector('[data-tab="' + t + '"]');
        if (!btn) return;
        if (t === active) {
            btn.classList.add('border-orange-500', 'text-orange-600', 'font-semibold');
            btn.classList.remove('border-transparent', 'text-slate-400');
        } else {
            btn.classList.remove('border-orange-500', 'text-orange-600', 'font-semibold');
            btn.classList.add('border-transparent', 'text-slate-400');
        }
    });
    localStorage.setItem('custProfileTab', active);
}

// Restore last active tab
const saved = localStorage.getItem('custProfileTab');
switchTab(TABS.includes(saved) ? saved : 'info');

// Auto-switch on server flash
@if(session('password_success')) switchTab('password'); @endif
@if(session('profile_success') && !session('password_success')) switchTab('info'); @endif

/* ─── Password visibility toggle ────────────────────────────── */
function togglePw(id) {
    const el = document.getElementById(id);
    el.type = el.type === 'password' ? 'text' : 'password';
}

/* ─── Password strength meter ───────────────────────────────── */
function checkStrength(pw) {
    let score = 0;
    if (pw.length >= 8)           score++;
    if (/[A-Z]/.test(pw))         score++;
    if (/[0-9]/.test(pw))         score++;
    if (/[^A-Za-z0-9]/.test(pw))  score++;

    const levels = [
        { w: '25%',  cls: 'bg-red-400',    txt: 'Weak'      },
        { w: '50%',  cls: 'bg-yellow-400', txt: 'Fair'      },
        { w: '75%',  cls: 'bg-blue-400',   txt: 'Good'      },
        { w: '100%', cls: 'bg-green-500',  txt: 'Strong ✓'  },
    ];
    const lvl = levels[Math.max(0, score - 1)];
    const bar = document.getElementById('strengthBar');
    const lbl = document.getElementById('strengthLabel');

    bar.style.width = pw.length ? lvl.w : '0';
    bar.className   = `h-full rounded-full transition-all duration-300 ${lvl.cls}`;
    lbl.textContent = pw.length ? lvl.txt : '';
}

/* ─── Profile photo preview & upload ────────────────────────── */

// Cache the original avatar src so we can revert on cancel
(function () {
    const img = document.getElementById('avatarPreview');
    if (img) img.dataset.original = img.src || '';
})();

function previewPhoto(input) {
    if (!input.files || !input.files[0]) return;
    const file = input.files[0];

    // Live preview inside the avatar box
    const reader = new FileReader();
    reader.onload = e => {
        const preview = document.getElementById('avatarPreview');
        const initial = document.getElementById('avatarInitial');
        preview.src = e.target.result;
        preview.classList.remove('hidden');
        initial.classList.add('hidden');
    };
    reader.readAsDataURL(file);

    // Transfer the file to the hidden form input
    const formInput = document.getElementById('photoFormInput');
    const dt = new DataTransfer();
    dt.items.add(file);
    formInput.files = dt.files;

    // Show confirm bar
    document.getElementById('photoFileName').textContent = file.name;
    document.getElementById('photoForm').classList.remove('hidden');
}

function cancelPhoto() {
    // Clear the file inputs
    document.getElementById('photoInput').value       = '';
    document.getElementById('photoFormInput').value   = '';

    // Hide the confirm bar
    document.getElementById('photoForm').classList.add('hidden');

    // Revert avatar preview to original
    const preview  = document.getElementById('avatarPreview');
    const initial  = document.getElementById('avatarInitial');
    const original = preview.dataset.original;

    if (original) {
        preview.src = original;
        preview.classList.remove('hidden');
        initial.classList.add('hidden');
    } else {
        preview.classList.add('hidden');
        initial.classList.remove('hidden');
    }
}
</script>
@endpush

@endsection