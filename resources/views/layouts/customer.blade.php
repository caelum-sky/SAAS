{{-- resources/views/layouts/customer.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — VulcanizingPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: { 50:'#fff7ed', 100:'#ffedd5', 400:'#fb923c', 500:'#f97316', 600:'#ea580c', 700:'#c2410c' },
                        dark:  { 700:'#334155', 800:'#1e293b', 900:'#0f172a' },
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }

        .nav-link        { display:flex; align-items:center; gap:12px; padding:10px 12px; border-radius:10px; font-size:14px; transition:all .15s; color:#94a3b8; }
        .nav-link:hover  { background:#1e293b; color:#fff; }
        .nav-link.active { background:#ea580c; color:#fff; font-weight:600; }
        .nav-link .icon  { width:20px; text-align:center; font-size:16px; flex-shrink:0; }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 flex h-screen overflow-hidden">

{{-- ══════════════ SIDEBAR ══════════════ --}}
<aside class="w-64 bg-dark-900 flex flex-col flex-shrink-0 h-screen" style="background:#0f172a">

    {{-- Logo --}}
    <div class="px-5 py-5 border-b border-slate-800">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 bg-brand-500 rounded-xl flex items-center justify-center text-xl shadow-lg shadow-orange-500/20">
                @if(auth()->user()->profile_photo_path)
                    <img src="{{ Storage::url(auth()->user()->profile_photo_path) }}"
                         alt="{{ auth()->user()->name }}"
                         class="w-full h-full object-cover">
                @else
                    <span class="text-sm font-bold text-white">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                @endif
            </div>
            <div>
               <div class="text-white text-sm font-semibold truncate">{{ auth()->user()->name }}</div>
                <div class="text-slate-500 text-xs truncate">{{ auth()->user()->email }}</div>
            </div>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">

        <div class="text-slate-600 text-xs font-semibold uppercase tracking-widest px-3 pb-2">Menu</div>

        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="icon">📊</span> Dashboard
        </a>

        <a href="{{ route('home-service.public', auth()->user()->shop?->slug ?? '#') }}"
           class="nav-link {{ request()->routeIs('home-service.public') ? 'active' : '' }}">
            <span class="icon">🏠</span> Request Home Service
        </a>

        <div class="text-slate-600 text-xs font-semibold uppercase tracking-widest px-3 pt-4 pb-2">Account</div>

        <a href="{{ route('profile.edit') }}"
           class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <span class="icon">👤</span> My Profile
        </a>

    </nav>

    {{-- ── User card (bottom of sidebar) ──────────────────────── --}}
    <div class="px-4 py-4 border-t border-slate-800">
        <div class="flex items-center gap-3 mb-3 min-w-0">

            {{-- Avatar: photo if set, otherwise initial --}}
            <div class="w-10 h-10 rounded-full overflow-hidden flex-shrink-0 bg-brand-500 flex items-center justify-center">
                @if(auth()->user()->profile_photo_path)
                    <img src="{{ Storage::url(auth()->user()->profile_photo_path) }}"
                         alt="{{ auth()->user()->name }}"
                         class="w-full h-full object-cover">
                @else
                    <span class="text-sm font-bold text-white">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                @endif
            </div>

            {{-- Name + email --}}
            <div class="flex-1 min-w-0">
                <div class="text-white text-sm font-semibold truncate">{{ auth()->user()->name }}</div>
                <div class="text-slate-500 text-xs truncate">{{ auth()->user()->email }}</div>
            </div>
        </div>

        {{-- Sign-out --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="text-xs text-slate-400 hover:text-orange-400 transition-colors">
                Sign out →
            </button>
        </form>
    </div>
</aside>

{{-- ══════════════ MAIN CONTENT ══════════════ --}}
<main class="flex-1 flex flex-col overflow-hidden">

    {{-- Top bar --}}
    <header class="bg-white border-b border-slate-100 px-8 py-4 flex items-center justify-between flex-shrink-0 shadow-sm">
        <div>
            <h1 class="text-xl font-bold text-slate-800">@yield('page-title', 'Dashboard')</h1>
            @hasSection('page-subtitle')
                <p class="text-sm text-slate-400 mt-0.5">@yield('page-subtitle')</p>
            @endif
        </div>
        <div class="flex items-center gap-3">
            @yield('page-actions')
        </div>
    </header>

    {{-- Flash messages --}}
    @if(session('profile_success') || session('password_success') || session('success'))
    <div class="mx-8 mt-5">
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
            <span>✅</span>
            <span>{{ session('profile_success') ?? session('password_success') ?? session('success') }}</span>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="mx-8 mt-5">
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
            <span>❌</span>
            <span>{{ session('error') }}</span>
        </div>
    </div>
    @endif

    @if($errors->any())
    <div class="mx-8 mt-5">
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
            <ul class="space-y-1">
                @foreach($errors->all() as $e)
                    <li class="flex items-center gap-2"><span>⚠️</span> {{ $e }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    {{-- Page content --}}
    <div class="flex-1 overflow-y-auto px-8 py-6">
        @yield('content')
    </div>

</main>

@stack('scripts')
</body>
</html>