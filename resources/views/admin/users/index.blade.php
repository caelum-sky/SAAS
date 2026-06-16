@extends('admin.layouts.admin')
@section('title', 'Manage Users')
@section('page-title', 'All Users')

@section('content')
<div class="flex items-center justify-between mb-6">
    <form method="GET" class="flex gap-2">
        <select name="role" onchange="this.form.submit()" class="border border-slate-200 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none">
            <option value="">All Roles</option>
            <option value="shop_owner" {{ request('role')==='shop_owner'?'selected':'' }}>🏪 Shop Owners</option>
            <option value="customer"   {{ request('role')==='customer'  ?'selected':'' }}>🚗 Customers</option>
            <option value="admin"      {{ request('role')==='admin'     ?'selected':'' }}>🛡️ Admins</option>
        </select>
        <select name="verified" onchange="this.form.submit()" class="border border-slate-200 rounded-lg px-3 py-2 text-sm bg-white focus:outline-none">
            <option value="">All Status</option>
            <option value="1" {{ request('verified')==='1'?'selected':'' }}>✅ Verified</option>
            <option value="0" {{ request('verified')==='0'?'selected':'' }}>⏳ Unverified</option>
        </select>
    </form>
    <button onclick="document.getElementById('createModal').classList.remove('hidden')"
        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium">+ Create User</button>
</div>

@if(session('success'))<div class="bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 text-sm mb-5">✅ {{ session('success') }}</div>@endif
@if(session('error'))<div class="bg-red-50 border border-red-200 text-red-800 rounded-xl px-4 py-3 text-sm mb-5">❌ {{ session('error') }}</div>@endif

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
                    @if($user->phone)<div class="text-xs text-slate-400">{{ $user->phone }}</div>@endif
                </td>
                <td class="px-5 py-3">
                    <form method="POST" action="{{ route('admin.users.role', $user) }}">
                        @csrf @method('PATCH')
                        <select name="role" onchange="this.form.submit()"
                            class="text-xs border rounded px-2 py-1 focus:outline-none
                            {{ $user->role==='admin'?'bg-red-50 border-red-200 text-red-700':($user->role==='shop_owner'?'bg-orange-50 border-orange-200 text-orange-700':'bg-blue-50 border-blue-200 text-blue-700') }}">
                            <option value="shop_owner" {{ $user->role==='shop_owner'?'selected':'' }}>🏪 Shop Owner</option>
                            <option value="customer"   {{ $user->role==='customer'  ?'selected':'' }}>🚗 Customer</option>
                            <option value="admin"      {{ $user->role==='admin'     ?'selected':'' }}>🛡️ Admin</option>
                        </select>
                    </form>
                </td>
                <td class="px-5 py-3">
                    @if($user->email_verified_at)
                        <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-medium">✅ Verified</span>
                    @else
                        <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full font-medium">⏳ Pending</span>
                    @endif
                    @if($user->id===auth()->id())<span class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full font-medium ml-1">You</span>@endif
                </td>
                <td class="px-5 py-3 text-xs text-slate-400">{{ $user->created_at->format('M d, Y') }}</td>
                <td class="px-5 py-3">
                    <div class="flex items-center gap-2 flex-wrap">
                        <button onclick="openEdit({{ $user->id }},'{{ addslashes($user->name) }}','{{ $user->email }}','{{ $user->phone }}')"
                            class="text-xs text-blue-500 hover:underline">Edit</button>
                        @if(!$user->email_verified_at)
                        <form method="POST" action="{{ route('admin.users.verify', $user) }}" class="inline">
                            @csrf @method('PATCH')
                            <button class="text-xs text-green-500 hover:underline">Verify</button>
                        </form>
                        @endif
                        <button onclick="openPW({{ $user->id }},'{{ addslashes($user->name) }}')"
                            class="text-xs text-orange-500 hover:underline">Reset PW</button>
                        @if($user->id!==auth()->id())
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline"
                              onsubmit="return confirm('Delete {{ addslashes($user->name) }}?')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-red-400 hover:underline">Delete</button>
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

{{-- Create Modal --}}
<div id="createModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
        <h3 class="font-bold text-lg mb-4">Create New User</h3>
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-3">
            @csrf
            <input type="text"     name="name"     placeholder="Full Name *"  required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
            <input type="email"    name="email"    placeholder="Email *"       required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
            <input type="tel"      name="phone"    placeholder="Phone"                  class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
            <input type="password" name="password" placeholder="Password *"    required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
            <select name="role" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-400">
                <option value="shop_owner">🏪 Shop Owner</option>
                <option value="customer">🚗 Customer</option>
                <option value="admin">🛡️ Admin</option>
            </select>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="document.getElementById('createModal').classList.add('hidden')"
                    class="flex-1 border border-slate-200 rounded-lg py-2.5 text-sm hover:bg-slate-50">Cancel</button>
                <button type="submit" class="flex-1 bg-red-500 hover:bg-red-600 text-white rounded-lg py-2.5 text-sm font-medium">Create</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Modal --}}
<div id="editModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
        <h3 class="font-bold text-lg mb-4">Edit User</h3>
        <form method="POST" id="editForm" class="space-y-3">
            @csrf @method('PUT')
            <input type="text"  name="name"  id="eName"  placeholder="Full Name *" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            <input type="email" name="email" id="eEmail" placeholder="Email *"      required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            <input type="tel"   name="phone" id="ePhone" placeholder="Phone"                 class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="document.getElementById('editModal').classList.add('hidden')"
                    class="flex-1 border border-slate-200 rounded-lg py-2.5 text-sm hover:bg-slate-50">Cancel</button>
                <button type="submit" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white rounded-lg py-2.5 text-sm font-medium">Save</button>
            </div>
        </form>
    </div>
</div>

{{-- Password Modal --}}
<div id="pwModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm p-6">
        <h3 class="font-bold text-lg mb-1">Reset Password</h3>
        <p class="text-sm text-slate-500 mb-4" id="pwName"></p>
        <form method="POST" id="pwForm" class="space-y-3">
            @csrf @method('PATCH')
            <input type="password" name="password" placeholder="New Password *" required minlength="8"
                class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="document.getElementById('pwModal').classList.add('hidden')"
                    class="flex-1 border border-slate-200 rounded-lg py-2.5 text-sm hover:bg-slate-50">Cancel</button>
                <button type="submit" class="flex-1 bg-orange-500 hover:bg-orange-600 text-white rounded-lg py-2.5 text-sm font-medium">Reset</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openEdit(id,name,email,phone){
    document.getElementById('eName').value=name;
    document.getElementById('eEmail').value=email;
    document.getElementById('ePhone').value=phone||'';
    document.getElementById('editForm').action='/admin/users/'+id;
    document.getElementById('editModal').classList.remove('hidden');
}
function openPW(id,name){
    document.getElementById('pwName').textContent='For: '+name;
    document.getElementById('pwForm').action='/admin/users/'+id+'/password';
    document.getElementById('pwModal').classList.remove('hidden');
}
</script>
@endpush
@endsection
