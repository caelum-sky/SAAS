{{-- resources/views/layouts/app.blade.php — REPLACE ENTIRELY --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — {{ auth()->user()?->shop?->name ?? 'VulcanizingPro' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: { 50:'#fff7ed', 100:'#ffedd5', 500:'#f97316', 600:'#ea580c', 700:'#c2410c', 900:'#7c2d12' },
                        steel: { 50:'#f8fafc', 100:'#f1f5f9', 200:'#e2e8f0', 700:'#334155', 800:'#1e293b', 900:'#0f172a' },
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .badge-yellow  { display:inline-flex;align-items:center;padding:2px 10px;border-radius:9999px;font-size:12px;font-weight:500;background:#fef9c3;color:#854d0e; }
        .badge-blue    { display:inline-flex;align-items:center;padding:2px 10px;border-radius:9999px;font-size:12px;font-weight:500;background:#dbeafe;color:#1e40af; }
        .badge-orange  { display:inline-flex;align-items:center;padding:2px 10px;border-radius:9999px;font-size:12px;font-weight:500;background:#ffedd5;color:#c2410c; }
        .badge-green   { display:inline-flex;align-items:center;padding:2px 10px;border-radius:9999px;font-size:12px;font-weight:500;background:#dcfce7;color:#166534; }
        .badge-red     { display:inline-flex;align-items:center;padding:2px 10px;border-radius:9999px;font-size:12px;font-weight:500;background:#fee2e2;color:#991b1b; }
        .badge-gray    { display:inline-flex;align-items:center;padding:2px 10px;border-radius:9999px;font-size:12px;font-weight:500;background:#f1f5f9;color:#475569; }
    </style>
    @stack('styles')
</head>
<body class="bg-steel-50 text-steel-800">

<div class="flex h-screen overflow-hidden">

    {{-- ── Sidebar ── --}}
    <aside class="w-64 bg-steel-900 text-white flex flex-col flex-shrink-0">

        {{-- Logo --}}
        <div class="px-6 py-5 border-b border-steel-700">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-brand-500 rounded-lg flex items-center justify-center text-xl">🔧</div>
                <div>
                    <div class="font-bold text-sm leading-tight">{{ auth()->user()?->shop?->name ?? 'VulcanizingPro' }}</div>
                    <div class="text-xs text-steel-400">Auto Repair SaaS</div>
                </div>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto">
            @php
                $navItems = [
                    ['route' => 'dashboard',          'icon' => '📊', 'label' => 'Dashboard'],
                    ['route' => 'bookings.index',      'icon' => '📅', 'label' => 'Bookings'],
                    ['route' => 'invoices.index',      'icon' => '🧾', 'label' => 'Invoices & Receipts'],
                    ['route' => 'customers.index',     'icon' => '👥', 'label' => 'Customers'],
                    ['route' => 'services.index',      'icon' => '⚙️', 'label' => 'Services'],
                    ['route' => 'equipment.index',     'icon' => '🛠️', 'label' => 'Equipment & Tools'],
                    ['route' => 'home-services.index', 'icon' => '🏠', 'label' => 'Home Service Requests'],
                    ['route' => 'shops.edit',          'icon' => '🏪', 'label' => 'Shop Settings'],
                ];
            @endphp

            @foreach($navItems as $item)
                @if(Route::has($item['route']))
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors
                          {{ request()->routeIs(explode('.', $item['route'])[0].'*') ? 'bg-brand-600 text-white' : 'text-steel-300 hover:bg-steel-800 hover:text-white' }}">
                    <span class="text-base w-5 text-center">{{ $item['icon'] }}</span>
                    <span>{{ $item['label'] }}</span>
                </a>
                @endif
            @endforeach

            {{-- Admin link (only for admins) --}}
            @if(auth()->user()?->role === 'admin')
            <div class="mt-3 pt-3 border-t border-steel-700">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors
                          {{ request()->routeIs('admin.*') ? 'bg-red-600 text-white' : 'text-red-300 hover:bg-steel-800 hover:text-white' }}">
                    <span class="text-base w-5 text-center">🛡️</span>
                    <span>Admin Panel</span>
                </a>
            </div>
            @endif
        </nav>

        {{-- User section --}}
        <div class="px-4 py-4 border-t border-steel-700">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-8 h-8 bg-brand-500 rounded-full flex items-center justify-center text-sm font-bold">
                    {{ strtoupper(substr(auth()->user()?->name ?? 'U', 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-medium truncate">{{ auth()->user()?->name }}</div>
                    <div class="text-xs text-steel-400 truncate">{{ auth()->user()?->email }}</div>
                </div>
            </div>
            <a href="{{ route('profile.edit') }}"
               class="block text-xs text-steel-400 hover:text-white transition-colors mb-2">
                ✏️ Edit Profile
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-xs text-steel-400 hover:text-white transition-colors">→ Sign out</button>
            </form>
        </div>
    </aside>

    {{-- ── Main content ── --}}
    <main class="flex-1 flex flex-col overflow-hidden">

        {{-- Top bar --}}
        <header class="bg-white border-b border-steel-200 px-8 py-4 flex items-center justify-between flex-shrink-0">
            <h1 class="text-xl font-semibold text-steel-800">@yield('page-title', 'Dashboard')</h1>
            <div class="flex items-center gap-3">
                @yield('page-actions')
            </div>
        </header>

        {{-- Flash messages --}}
        <div class="px-8 pt-4 space-y-2">
            @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">
                ✅ {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm">
                ❌ {{ session('error') }}
            </div>
            @endif
            @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>

        {{-- Page content --}}
        <div class="flex-1 overflow-y-auto px-8 py-6">
            @yield('content')
        </div>
    </main>
</div>

@stack('scripts')
</body>
</html>
