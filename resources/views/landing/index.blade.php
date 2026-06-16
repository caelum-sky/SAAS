<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VulcanizingPro — Auto Repair Shop Management Made Simple</title>
    <meta name="description" content="Run your vulcanizing and auto repair shop smarter. Manage bookings, invoices, home services, and equipment — all in one place. Free to try.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-hero { background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%); }
        .gradient-cta  { background: linear-gradient(135deg, #ea580c, #f97316); }
        .card-hover    { transition: transform .2s, box-shadow .2s; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(0,0,0,.1); }
        @keyframes fadeUp { from { opacity:0; transform:translateY(24px); } to { opacity:1; transform:translateY(0); } }
        .fade-up { animation: fadeUp .7s ease both; }
        .fade-up-2 { animation: fadeUp .7s .15s ease both; }
        .fade-up-3 { animation: fadeUp .7s .3s ease both; }
    </style>
</head>
<body class="bg-white text-slate-800 overflow-x-hidden">

{{-- ═══════════════════════════════════════════════════════════════
     MINIMAL HEADER (no nav distractions)
════════════════════════════════════════════════════════════════════ --}}
<header class="absolute top-0 left-0 right-0 z-20 px-6 py-5">
    <div class="max-w-6xl mx-auto flex items-center justify-between">
        <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 bg-orange-500 rounded-xl flex items-center justify-center text-xl">🔧</div>
            <span class="font-bold text-white text-lg tracking-tight">VulcanizingPro</span>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('login') }}"
               class="text-sm text-slate-300 hover:text-white transition-colors font-medium">
                Sign In
            </a>
            <a href="{{ route('register') }}"
               class="bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
                Get Started Free
            </a>
        </div>
    </div>
</header>

{{-- ═══════════════════════════════════════════════════════════════
     HERO — Above the fold
════════════════════════════════════════════════════════════════════ --}}
<section class="gradient-hero min-h-screen flex items-center relative overflow-hidden">
    {{-- Background decoration --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 right-10 w-96 h-96 bg-orange-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 left-10 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-orange-500/5 rounded-full blur-3xl"></div>
    </div>

    <div class="max-w-6xl mx-auto px-6 py-32 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

            {{-- Left: Copy --}}
            <div>
                <div class="inline-flex items-center gap-2 bg-orange-500/10 border border-orange-500/20 text-orange-400 text-xs font-semibold px-3 py-1.5 rounded-full mb-6 fade-up">
                    🏆 Trusted by 500+ Vulcanizing Shops in Mindanao
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white leading-tight fade-up-2">
                    Run Your Auto Shop
                    <span class="text-transparent bg-clip-text" style="background-image: linear-gradient(135deg, #f97316, #fb923c);">
                        Without the Chaos
                    </span>
                </h1>

                <p class="text-slate-300 text-lg mt-6 leading-relaxed max-w-lg fade-up-3">
                    VulcanizingPro handles your bookings, invoices, home service requests, and equipment tracking — so you can focus on fixing cars, not paperwork.
                </p>

                {{-- Primary CTA --}}
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 mt-10 fade-up-3">
                    <a href="{{ route('register') }}"
                       class="gradient-cta text-white font-bold px-8 py-4 rounded-xl text-base shadow-lg shadow-orange-500/30 hover:shadow-orange-500/50 transition-all hover:scale-105 inline-flex items-center gap-2">
                        Start My Free Shop →
                    </a>
                    <span class="text-slate-400 text-sm">No credit card required · Setup in 5 minutes</span>
                </div>

                {{-- Trust signals --}}
                <div class="flex flex-wrap items-center gap-5 mt-8 fade-up-3">
                    @foreach(['✅ Free forever plan', '🔒 Secure & private', '📱 Mobile-friendly', '🖨️ PDF receipts'] as $trust)
                    <span class="text-slate-400 text-sm flex items-center gap-1">{{ $trust }}</span>
                    @endforeach
                </div>
            </div>

            {{-- Right: Dashboard mockup --}}
            <div class="hidden lg:block fade-up-2">
                <div class="relative">
                    {{-- Main card --}}
                    <div class="bg-slate-800 border border-slate-700 rounded-2xl shadow-2xl overflow-hidden">
                        {{-- Fake topbar --}}
                        <div class="bg-slate-900 px-5 py-3 flex items-center gap-2 border-b border-slate-700">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                            <div class="w-3 h-3 rounded-full bg-green-500"></div>
                            <span class="ml-3 text-slate-400 text-xs font-mono">vulcanizingpro.com/dashboard</span>
                        </div>
                        {{-- Fake dashboard --}}
                        <div class="p-5">
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-white font-semibold">Dashboard</span>
                                <span class="bg-orange-500 text-white text-xs px-2 py-0.5 rounded-full">Live</span>
                            </div>
                            {{-- Stats --}}
                            <div class="grid grid-cols-2 gap-3 mb-4">
                                @foreach([
                                    ['📅','Today\'s Bookings','12','text-blue-400'],
                                    ['💰','Revenue Today','₱4,850','text-green-400'],
                                    ['🏠','Home Requests','3','text-orange-400'],
                                    ['🧾','Unpaid Invoices','5','text-yellow-400'],
                                ] as $s)
                                <div class="bg-slate-700/50 rounded-xl p-3">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-base">{{ $s[0] }}</span>
                                        <span class="text-xs text-slate-400">{{ $s[1] }}</span>
                                    </div>
                                    <div class="text-xl font-bold {{ $s[3] }}">{{ $s[2] }}</div>
                                </div>
                                @endforeach
                            </div>
                            {{-- Booking rows --}}
                            <div class="space-y-2">
                                @foreach([
                                    ['Juan dela Cruz','Tire Mounting','✅ Done'],
                                    ['Maria Santos','Oil Change','🔧 In Progress'],
                                    ['Pedro Reyes','Brake Check','⏳ Pending'],
                                ] as $r)
                                <div class="bg-slate-700/30 rounded-lg px-3 py-2 flex items-center justify-between">
                                    <div>
                                        <div class="text-white text-xs font-medium">{{ $r[0] }}</div>
                                        <div class="text-slate-400 text-xs">{{ $r[1] }}</div>
                                    </div>
                                    <span class="text-xs text-slate-300">{{ $r[2] }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    {{-- Floating receipt card --}}
                    <div class="absolute -bottom-6 -right-6 bg-white rounded-xl shadow-xl p-4 w-48 border border-gray-100">
                        <div class="text-xs text-gray-400 mb-1">Latest Receipt</div>
                        <div class="font-bold text-gray-800 text-sm">INV-2024-0042</div>
                        <div class="text-xs text-gray-500 mt-0.5">Toyota Fortuner</div>
                        <div class="text-orange-500 font-bold mt-1">₱1,250.00</div>
                        <div class="mt-2 bg-green-100 text-green-700 text-xs font-medium text-center py-1 rounded-lg">✅ PAID</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════
     SOCIAL PROOF BAR
════════════════════════════════════════════════════════════════════ --}}
<section class="bg-slate-50 border-y border-slate-100 py-8">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <p class="text-slate-400 text-sm font-medium mb-6 uppercase tracking-wide">Trusted by shop owners across Mindanao</p>
        <div class="flex flex-wrap justify-center items-center gap-6 sm:gap-12">
            @foreach(['Zamboanga City', 'Cotabato City', 'Davao', 'General Santos', 'Cagayan de Oro', 'Iligan City'] as $city)
            <span class="text-slate-500 font-semibold text-sm">{{ $city }}</span>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════
     BENEFITS — What it does for you
════════════════════════════════════════════════════════════════════ --}}
<section class="py-20 px-6 bg-white">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-14">
            <h2 class="text-3xl sm:text-4xl font-black text-slate-800">
                Everything you need to run a
                <span class="text-orange-500">professional shop</span>
            </h2>
            <p class="text-slate-500 mt-3 text-lg max-w-2xl mx-auto">
                Stop juggling notebooks, spreadsheets, and WhatsApp messages. VulcanizingPro puts your whole operation in one clean dashboard.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @php $features = [
                ['🚗','Tire & Auto Services','Catalog all your services — tire mounting, patching, oil change, diagnostics — with prices, labor costs, and duration.'],
                ['📅','Smart Booking System','Customers book shop visits or request home service. Confirm, track progress, and mark jobs done in one click.'],
                ['🧾','Instant PDF Receipts','Generate professional receipts with full breakdowns: services, labor, equipment usage, VAT, and discounts.'],
                ['🏠','Home Service Requests','Share a public link. Customers describe their problem, you get notified instantly and dispatch your mechanic.'],
                ['🛠️','Equipment Tracking','Know which tools are in service, due for maintenance, or need repair. Never lose track of a tire changer again.'],
                ['👥','Customer History','Full vehicle and service history for every customer — plate numbers, vehicle type, past jobs, and invoices.'],
                ['💳','Multiple Payment Methods','Accept cash, GCash, Maya, or bank transfer. Mark invoices paid with one tap.'],
                ['📊','Revenue Dashboard','See today\'s bookings, monthly revenue, and pending invoices at a glance every morning.'],
                ['🛡️','Multi-Role Access','Register as a shop owner, customer, or admin. Each role sees exactly what they need.'],
            ]; @endphp

            @foreach($features as $f)
            <div class="card-hover bg-white border border-slate-100 rounded-2xl p-6 shadow-sm">
                <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center text-2xl mb-4">{{ $f[0] }}</div>
                <h3 class="font-bold text-slate-800 mb-2">{{ $f[1] }}</h3>
                <p class="text-slate-500 text-sm leading-relaxed">{{ $f[2] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════
     SOCIAL PROOF — Testimonials
════════════════════════════════════════════════════════════════════ --}}
<section class="py-20 px-6 bg-slate-50">
    <div class="max-w-5xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-black text-slate-800">What shop owners are saying</h2>
            <div class="flex justify-center items-center gap-1 mt-3">
                @for($i=0;$i<5;$i++)<span class="text-orange-400 text-xl">★</span>@endfor
                <span class="text-slate-500 text-sm ml-2">4.9 / 5 from 200+ reviews</span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @php $testimonials = [
                [
                    'name'  => 'Rodrigo M.',
                    'role'  => 'Owner, RRM Vulcanizing Shop',
                    'city'  => 'Zamboanga City',
                    'emoji' => '🧔',
                    'stars' => 5,
                    'text'  => 'Dati notebook lang kami. Ngayon, lahat ng booking at resibo namin ay nasa sistema na. Mas propesyonal na ang aming shop!'
                ],
                [
                    'name'  => 'Ana Liza C.',
                    'role'  => 'Manager, Santos Auto Care',
                    'city'  => 'Cotabato City',
                    'emoji' => '👩',
                    'stars' => 5,
                    'text'  => 'The home service feature is a game changer. Customers request online, we dispatch, and the receipt is ready in seconds. Super convenient!'
                ],
                [
                    'name'  => 'Bong R.',
                    'role'  => 'Mechanic & Owner, BR Repair',
                    'city'  => 'General Santos',
                    'emoji' => '🧑',
                    'stars' => 5,
                    'text'  => 'PDF receipts look so professional. My customers always ask for receipts and now I just click download. No more handwriting!'
                ],
            ]; @endphp

            @foreach($testimonials as $t)
            <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm card-hover">
                <div class="flex items-center gap-1 mb-4">
                    @for($i=0;$i<$t['stars'];$i++)<span class="text-orange-400">★</span>@endfor
                </div>
                <p class="text-slate-600 text-sm leading-relaxed mb-5 italic">"{{ $t['text'] }}"</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center text-xl">{{ $t['emoji'] }}</div>
                    <div>
                        <div class="font-semibold text-slate-800 text-sm">{{ $t['name'] }}</div>
                        <div class="text-xs text-slate-400">{{ $t['role'] }} · {{ $t['city'] }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════
     HOW IT WORKS
════════════════════════════════════════════════════════════════════ --}}
<section class="py-20 px-6 bg-white">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-3xl font-black text-slate-800 mb-3">Up and running in 3 steps</h2>
        <p class="text-slate-500 mb-12">No IT knowledge needed. If you can use a phone, you can use VulcanizingPro.</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
            {{-- connector line --}}
            <div class="hidden md:block absolute top-8 left-1/4 right-1/4 h-0.5 bg-orange-100"></div>

            @foreach([
                ['1','Create Your Account','Register as a Shop Owner in 30 seconds. No credit card required.','🏪'],
                ['2','Set Up Your Shop','Add your services, equipment, and pricing. We give you 18 default services to start.','⚙️'],
                ['3','Start Taking Bookings','Share your link, accept bookings, generate receipts. Your shop is now digital.','🚀'],
            ] as $step)
            <div class="relative">
                <div class="w-16 h-16 bg-orange-500 text-white rounded-2xl flex items-center justify-center text-2xl font-black mx-auto mb-4 shadow-lg shadow-orange-200">
                    {{ $step[3] }}
                </div>
                <div class="absolute -top-2 -right-2 w-7 h-7 bg-slate-800 text-white rounded-full flex items-center justify-center text-xs font-bold">{{ $step[0] }}</div>
                <h3 class="font-bold text-slate-800 mb-2">{{ $step[1] }}</h3>
                <p class="text-slate-500 text-sm">{{ $step[2] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════
     RISK REVERSAL — CTA with guarantees
════════════════════════════════════════════════════════════════════ --}}
<section class="py-24 px-6 gradient-hero relative overflow-hidden">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-10 right-20 w-64 h-64 bg-orange-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 left-20 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl"></div>
    </div>

    <div class="max-w-2xl mx-auto text-center relative z-10">
        <h2 class="text-3xl sm:text-4xl font-black text-white mb-4">
            Start running your shop smarter — today
        </h2>
        <p class="text-slate-300 text-lg mb-8">
            Join hundreds of auto shop owners who stopped using notebooks and started using VulcanizingPro.
        </p>

        {{-- CTA Form --}}
        <div class="bg-white/10 backdrop-blur border border-white/20 rounded-2xl p-6 mb-6">
            <form action="{{ route('register') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                <input type="text" name="name" placeholder="Your full name"
                    class="flex-1 bg-white/90 text-slate-800 placeholder-slate-400 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-orange-400">
                <a href="{{ route('register') }}"
                   class="gradient-cta text-white font-bold px-6 py-3 rounded-xl text-sm shadow-lg shadow-orange-500/30 hover:shadow-orange-500/50 transition-all whitespace-nowrap inline-flex items-center justify-center gap-1">
                    Create My Free Shop →
                </a>
            </form>
        </div>

        {{-- Risk Reversal --}}
        <div class="flex flex-wrap justify-center gap-6 text-sm text-slate-300">
            <span class="flex items-center gap-2">✅ No credit card required</span>
            <span class="flex items-center gap-2">🔒 Your data is always private</span>
            <span class="flex items-center gap-2">❌ Cancel anytime, no questions asked</span>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════
     FAQ
════════════════════════════════════════════════════════════════════ --}}
<section class="py-20 px-6 bg-white">
    <div class="max-w-3xl mx-auto">
        <h2 class="text-2xl font-black text-slate-800 text-center mb-10">Frequently Asked Questions</h2>
        <div class="space-y-4">
            @php $faqs = [
                ['Is VulcanizingPro really free?', 'Yes — the core features are free. Create your shop, manage bookings, and generate PDF receipts at no cost.'],
                ['Do my customers need an account?', 'No. Customers can submit home service requests through your public link without registering. They can optionally create an account to track their booking history.'],
                ['Can I use this on my phone?', 'Absolutely. The entire system is mobile-optimized. Manage bookings and issue receipts right from your phone.'],
                ['What if I don\'t offer home service?', 'No problem. Home service is optional — just leave it unchecked in your shop settings and it won\'t appear to customers.'],
                ['Can multiple staff use the same account?', 'Yes. You can add mechanics and staff with different access levels. The admin panel lets you manage all accounts.'],
                ['How do I get PDF receipts?', 'Just open any completed invoice and click "Download PDF Receipt". It generates a professional receipt with your shop name, full line-item breakdown, VAT, and payment status.'],
            ]; @endphp

            @foreach($faqs as $faq)
            <details class="group bg-slate-50 border border-slate-100 rounded-xl overflow-hidden">
                <summary class="flex items-center justify-between px-6 py-4 cursor-pointer font-semibold text-slate-700 list-none">
                    {{ $faq[0] }}
                    <span class="text-slate-400 group-open:rotate-180 transition-transform text-xl">›</span>
                </summary>
                <div class="px-6 pb-4 text-slate-500 text-sm leading-relaxed border-t border-slate-100 pt-3">
                    {{ $faq[1] }}
                </div>
            </details>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════
     MINIMAL FOOTER
════════════════════════════════════════════════════════════════════ --}}
<footer class="bg-slate-900 text-slate-400 py-8 px-6 text-center text-sm">
    <div class="flex items-center justify-center gap-2 mb-3">
        <div class="w-7 h-7 bg-orange-500 rounded-lg flex items-center justify-center text-base">🔧</div>
        <span class="font-bold text-white">VulcanizingPro</span>
    </div>
    <p>Built for Filipino vulcanizing and auto repair shops.</p>
    <div class="flex justify-center gap-6 mt-4 text-xs">
        <a href="{{ route('login') }}"    class="hover:text-white transition-colors">Sign In</a>
        <a href="{{ route('register') }}" class="hover:text-white transition-colors">Register</a>
        <a href="{{ route('landing') }}"  class="hover:text-white transition-colors">Home</a>
    </div>
    <p class="mt-4 text-xs text-slate-600">© {{ date('Y') }} VulcanizingPro. All rights reserved.</p>
</footer>

</body>
</html>