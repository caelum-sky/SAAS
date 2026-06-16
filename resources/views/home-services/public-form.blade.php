{{-- resources/views/home-services/public-form.blade.php --}}
{{-- Standalone public page — no auth required --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Service Request — {{ $shop->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gradient-to-br from-orange-50 to-slate-100 min-h-screen py-8 px-4">

<div class="max-w-lg mx-auto">

    {{-- Shop header --}}
    <div class="bg-white rounded-2xl shadow-sm border border-orange-100 p-6 mb-6 text-center">
        <div class="w-14 h-14 bg-orange-100 rounded-full flex items-center justify-center text-3xl mx-auto mb-3">🔧</div>
        <h1 class="text-xl font-bold text-gray-800">{{ $shop->name }}</h1>
        <p class="text-sm text-gray-500 mt-1">{{ $shop->address }}, {{ $shop->city }}</p>
        <p class="text-sm text-gray-500">{{ $shop->phone }}</p>
        <div class="mt-3 inline-flex items-center gap-1.5 bg-orange-50 text-orange-700 text-xs font-medium px-3 py-1 rounded-full">
            🏠 Home Service Available within {{ $shop->home_service_radius_km }}km
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl p-4 mb-6 text-sm font-medium">
        ✅ {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl p-4 mb-6 text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('home-service.public.store', $shop->slug) }}"
          class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-5">
        @csrf

        <h2 class="font-semibold text-gray-700 text-lg">Request Home Service</h2>

        {{-- Personal Info --}}
        <div class="space-y-3">
            <div class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Your Information</div>
            <div class="grid grid-cols-2 gap-3">
                <div class="col-span-2">
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}" required
                        placeholder="Full Name *"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                </div>
                <div>
                    <input type="tel" name="customer_phone" value="{{ old('customer_phone') }}" required
                        placeholder="Phone Number *"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                </div>
                <div>
                    <input type="email" name="customer_email" value="{{ old('customer_email') }}"
                        placeholder="Email (optional)"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                </div>
                <div class="col-span-2">
                    <textarea name="customer_address" rows="2" required
                        placeholder="Full Address / Location *"
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">{{ old('customer_address') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Vehicle --}}
        <div class="space-y-3">
            <div class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Vehicle Information</div>
            <div class="grid grid-cols-3 gap-3">
                <input type="text" name="vehicle_make" value="{{ old('vehicle_make') }}"
                    placeholder="Make (e.g. Toyota)"
                    class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                <input type="text" name="vehicle_model" value="{{ old('vehicle_model') }}"
                    placeholder="Model"
                    class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                <input type="text" name="vehicle_plate" value="{{ old('vehicle_plate') }}"
                    placeholder="Plate Number"
                    class="border border-gray-200 rounded-xl px-3 py-2.5 text-sm font-mono uppercase focus:outline-none focus:ring-2 focus:ring-orange-400">
            </div>
        </div>

        {{-- Problem --}}
        <div class="space-y-3">
            <div class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Service Request</div>
            <textarea name="problem_description" rows="3" required
                placeholder="Describe your problem or what service you need… *"
                class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">{{ old('problem_description') }}</textarea>
        </div>

        {{-- Urgency --}}
        <div class="space-y-2">
            <div class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Urgency</div>
            <div class="grid grid-cols-3 gap-2">
                @foreach(['normal' => ['label' => 'Normal', 'icon' => '🕐', 'color' => 'border-gray-200 hover:border-gray-400'],
                           'urgent' => ['label' => 'Urgent', 'icon' => '⚡', 'color' => 'border-orange-200 hover:border-orange-400'],
                           'emergency' => ['label' => 'Emergency', 'icon' => '🚨', 'color' => 'border-red-200 hover:border-red-400']] as $val => $opt)
                <label class="cursor-pointer">
                    <input type="radio" name="urgency" value="{{ $val }}" class="sr-only peer" {{ old('urgency', 'normal') === $val ? 'checked' : '' }}>
                    <div class="border-2 {{ $opt['color'] }} peer-checked:border-orange-500 peer-checked:bg-orange-50 rounded-xl p-3 text-center transition-colors">
                        <div class="text-xl">{{ $opt['icon'] }}</div>
                        <div class="text-xs font-semibold mt-1">{{ $opt['label'] }}</div>
                    </div>
                </label>
                @endforeach
            </div>
        </div>

        <button type="submit"
            class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3.5 rounded-xl text-sm transition-colors">
            🏠 Submit Home Service Request
        </button>

        <p class="text-xs text-gray-400 text-center">We'll call you back to confirm your appointment.</p>
    </form>
</div>

</body>
</html>
