{{-- resources/views/auth/verify-email.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email — VulcanizingPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gradient-to-br from-orange-50 to-slate-100 min-h-screen flex items-center justify-center py-12 px-4">

<div class="w-full max-w-md">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center">

        <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center text-4xl mx-auto mb-5">✉️</div>
        <h1 class="text-xl font-bold text-gray-800 mb-2">Check your email</h1>
        <p class="text-sm text-gray-500 mb-6">
            Thanks for registering! Before using VulcanizingPro, please verify your email address by clicking the link we sent to
            <strong class="text-gray-700">{{ auth()->user()->email }}</strong>.
        </p>

        @if (session('status') == 'verification-link-sent')
        <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl p-3 mb-5 text-sm">
            ✅ A new verification link has been sent to your email!
        </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}" class="mb-4">
            @csrf
            <button type="submit"
                class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3 rounded-xl text-sm transition-colors">
                Resend Verification Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm text-gray-400 hover:text-gray-600 hover:underline">
                Sign out and use a different account
            </button>
        </form>
    </div>
</div>

</body>
</html>
