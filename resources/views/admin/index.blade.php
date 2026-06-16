{{-- resources/views/admin/users/index.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users — Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-slate-50 min-h-screen flex">

{{-- Sidebar (reuse admin nav) --}}
<aside class="w-56 bg-slate-900 text-white flex flex-col flex-shrink-0 min-h-screen">
    <div class="px-5 py-5 border-b border-slate-700">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 bg-red-500 rounded-lg flex items-center justify-center text-sm">🛡️</div>
            <div><div class="font-bold text-sm">Admin Panel</div><div class="text-xs text-slate-400">VulcanizingPro</div></div>
        </div>
    </div>
    <nav class="flex-1 px-3 py-4 space-y-0.5">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm text-slate-300 hover:bg-slate-800">📊 Overview</a>
        <a href="{{ route('admin.users') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm bg-red-600 text-white">👥 All Users</a>
        <a href="{{ route('admin.shops') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm text-slate-300 hover:bg-slate-800">🏪 All Shops</a>
    </nav>
    <div class="px-4 py-4 border-t border-slate-700">
        <a href="{{ route('dashboard') }}" class="text-xs text-slate-400 hover:text-white block mb-1">← Back to Shop</a>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-xs text-slate-400 hover:text-white">Sign out</button></form>
    </div>
</aside>

<main class="flex-1 p-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-slate-800">All Users</h1>
        <span class="text-sm text-slate-400">{{ $users->total() }} total</span>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 text-sm mb-5">✅ {{ session('success') }}</div>
    @endif

    {{-- Filter --}}
    <form method="GET" class="flex gap-3 mb-5">
        <select name="role" onchange="this.form.submit()"
            class="border border-slate-200 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none">
            <option value="">All Roles</option>
            <option value="shop_owner" {{ request('role') === 'shop_owner' ? 'selected' : '' }}>Shop Owners</option>
            <option value="customer"   {{ request('role') === 'customer'   ? 'selected' : '' }}>Customers</option>
            <option value="admin"      {{ request('role') === 'admin'      ? 'selected' : '' }}>Admins</option>
        </select>
        <select name="verified" onchange="this.form.submit()"
            class="border border-slate-200 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none">
            <option value="">All Verification</option>
            <option value="1" {{ request('verified') === '1' ? 'selected' : '' }}>Verified</option>
            <option value="0" {{ request('verified') === '0' ? 'selected' : '' }}>Unverified</option>
        </select>
    </form>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">User</th>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">Role</th>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">Status</th>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">Joined</th>
                    <th class="text-left px-5 py-3 font-semibold text-slate-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($users as $user)
                <tr class="hover:bg-slate-50">
                    <td class="px-5 py-3">
                        <div class="font-medium">{{ $user->name }}</div>
                        <div class="text-xs text-slate-400">{{ $user->email }}</div>
                        @if($user->phone) <div class="text-xs text-slate-400">{{ $user->phone }}</div> @endif
                    </td>
                    <td class="px-5 py-3">
                        <form method="POST" action="{{ route('admin.users.role', $user) }}">
                            @csrf @method('PATCH')
                            <select name="role" onchange="this.form.submit()"
                                class="text-xs border border-slate-200 rounded px-2 py-1 focus:outline-none">
                                <option value="shop_owner" {{ $user->role === 'shop_owner' ? 'selected' : '' }}>🏪 Shop Owner</option>
                                <option value="customer"   {{ $user->role === 'customer'   ? 'selected' : '' }}>🚗 Customer</option>
                                <option value="admin"      {{ $user->role === 'admin'       ? 'selected' : '' }}>🛡️ Admin</option>
                            </select>
                        </form>
                    </td>
                    <td class="px-5 py-3">
                        @if($user->email_verified_at)
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-medium">✅ Verified</span>
                        @else
                            <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full font-medium">⏳ Unverified</span>
                        @endif
                        @if($user->id === auth()->id())
                            <span class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full font-medium ml-1">You</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-xs text-slate-400">{{ $user->created_at->format('M d, Y') }}</td>
                    <td class="px-5 py-3">
                        <div class="flex gap-2">
                            {{-- Resend verification --}}
                            @if(!$user->email_verified_at)
                            <form method="POST" action="{{ route('admin.users.verify', $user) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="text-xs text-blue-500 hover:underline">Verify</button>
                            </form>
                            @endif
                            {{-- Delete --}}
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                  onsubmit="return confirm('Delete {{ addslashes($user->name) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-red-400 hover:underline">Delete</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-5 py-10 text-center text-slate-400">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-5 py-4 border-t border-slate-100">{{ $users->links() }}</div>
    </div>
</main>
</body>
</html>
