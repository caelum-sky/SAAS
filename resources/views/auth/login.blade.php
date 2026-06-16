{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — VulcanizingPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gradient-to-br from-orange-50 to-slate-100 min-h-screen flex items-center justify-center py-12 px-4">

<div class="w-full max-w-md">
    <div class="text-center mb-8">
        <div class="w-14 h-14 bg-orange-500 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-4">🔧</div>
        <h1 class="text-2xl font-bold text-gray-800">Welcome back</h1>
        <p class="text-gray-500 text-sm mt-1">VulcanizingPro — Auto Shop Management</p>
    </div>

    @if ($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-5 text-sm">
        @foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
    </div>
    @endif

    @if (session('status'))
    <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl p-4 mb-5 text-sm">
        {{ session('status') }}
    </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
            </div>

            <div>
                <div class="flex justify-between mb-1">
                    <label class="text-sm font-medium text-gray-700">Password</label>
                    @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs text-orange-500 hover:underline">Forgot password?</a>
                    @endif
                </div>
                <input type="password" name="password" required
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
            </div>

            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="remember" class="rounded text-orange-500">
                <span class="text-sm text-gray-600">Remember me</span>
            </label>

            <button type="submit"
                class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3 rounded-xl text-sm transition-colors">
                Sign In
            </button>
        </form>

        {{-- Demo credentials --}}
        <div class="mt-5 p-3 bg-orange-50 rounded-xl text-xs text-orange-700">
            <div class="font-semibold mb-1">Demo Account:</div>
            <div>Email: <span class="font-mono">demo@vulcanizingpro.com</span></div>
            <div>Password: <span class="font-mono">password</span></div>
        </div>

        <p class="text-center text-sm text-gray-500 mt-5">
            No account? <a href="{{ route('register') }}" class="text-orange-500 hover:underline font-medium">Register here</a>
        </p>
    </div>
</div>

</body>
</html>
