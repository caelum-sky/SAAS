{{-- resources/views/auth/register.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — VulcanizingPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gradient-to-br from-orange-50 to-slate-100 min-h-screen flex items-center justify-center py-12 px-4">

<div class="w-full max-w-md">
    <div class="text-center mb-8">
        <div class="w-14 h-14 bg-orange-500 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-4">🔧</div>
        <h1 class="text-2xl font-bold text-gray-800">Create your account</h1>
        <p class="text-gray-500 text-sm mt-1">VulcanizingPro — Auto Shop Management</p>
    </div>

    @if ($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-5 text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
        </ul>
    </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            {{-- Role selection --}}
            <div class="mb-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">I am registering as *</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="shop_owner" class="sr-only peer"
                            {{ old('role', 'shop_owner') === 'shop_owner' ? 'checked' : '' }}>
                        <div class="border-2 border-gray-200 peer-checked:border-orange-500 peer-checked:bg-orange-50 rounded-xl p-3 text-center transition-colors">
                            <div class="text-2xl mb-1">🏪</div>
                            <div class="text-sm font-semibold text-gray-700">Shop Owner</div>
                            <div class="text-xs text-gray-400 mt-0.5">Manage my auto shop</div>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="customer" class="sr-only peer"
                            {{ old('role') === 'customer' ? 'checked' : '' }}>
                        <div class="border-2 border-gray-200 peer-checked:border-orange-500 peer-checked:bg-orange-50 rounded-xl p-3 text-center transition-colors">
                            <div class="text-2xl mb-1">🚗</div>
                            <div class="text-sm font-semibold text-gray-700">Customer</div>
                            <div class="text-xs text-gray-400 mt-0.5">Book services for my vehicle</div>
                        </div>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address *</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                <p class="text-xs text-gray-400 mt-1">A verification email will be sent to this address.</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                <input type="tel" name="phone" value="{{ old('phone') }}"
                    placeholder="e.g. 09171234567"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password *</label>
                <input type="password" name="password" required
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password *</label>
                <input type="password" name="password_confirmation" required
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
            </div>

            <button type="submit"
                class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3 rounded-xl text-sm transition-colors mt-2">
                Create Account & Verify Email →
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-5">
            Already have an account?
            <a href="{{ route('login') }}" class="text-orange-500 hover:underline font-medium">Sign in</a>
        </p>
    </div>
</div>

</body>
</html>
