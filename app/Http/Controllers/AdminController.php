<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;                  // ← correct import
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Shop;
use App\Models\Booking;
use App\Models\Invoice;
class AdminController extends Controller
{
    public function profile(): View              // ← uses Illuminate\View\View
    {
        return view('admin.profile', [
            'user' => auth()->user(),
        ]);
    }  

// ── Dashboard ──────────────────────────────────────────────────────────
    public function dashboard()
    {
        $stats = [
            'total_users'    => User::count(),
            'shop_owners'    => User::where('role', 'shop_owner')->count(),
            'customers'      => User::where('role', 'customer')->count(),
            'active_shops'   => Shop::where('is_active', true)->count(),
            'total_bookings' => Booking::count(),
            'total_invoices' => Invoice::count(),
            'unverified'     => User::whereNull('email_verified_at')->count(),
            'total_revenue'  => Invoice::where('status', 'paid')->sum('total_amount'),
        ];
        $recentUsers = User::latest()->limit(10)->get();
        return view('admin.dashboard', compact('stats', 'recentUsers'));
    }

    // ── Users CRUD ─────────────────────────────────────────────────────────
    public function users(Request $request)
    {
        $query = User::latest();
        if ($request->filled('role'))     $query->where('role', $request->role);
        if ($request->filled('verified')) {
            $request->verified == '1'
                ? $query->whereNotNull('email_verified_at')
                : $query->whereNull('email_verified_at');
        }
        $users = $query->paginate(20)->withQueryString();
        return view('admin.users.index', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'nullable|string|max:20',
            'role'     => 'required|in:admin,shop_owner,customer',
            'password' => ['required', Password::min(8)],
        ]);
        User::create([
            'name'              => $data['name'],
            'email'             => $data['email'],
            'phone'             => $data['phone'] ?? null,
            'role'              => $data['role'],
            'password'          => Hash::make($data['password']),
            'email_verified_at' => now(),
        ]);
        return back()->with('success', "User {$data['name']} created.");
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ]);
        if ($user->email !== $data['email']) $data['email_verified_at'] = null;
        $user->update($data);
        return back()->with('success', "{$user->name} updated.");
    }

    public function updateUserRole(Request $request, User $user)
    {
        $request->validate(['role' => 'required|in:admin,shop_owner,customer']);
        if ($user->id === auth()->id() && $request->role !== 'admin')
            return back()->with('error', 'You cannot remove your own admin role.');
        $user->update(['role' => $request->role]);
        return back()->with('success', "{$user->name}'s role changed to {$request->role}.");
    }

    public function verifyUser(User $user)
    {
        $user->update(['email_verified_at' => now()]);
        return back()->with('success', "{$user->name} verified.");
    }

    public function resetUserPassword(Request $request, User $user)
    {
        $request->validate(['password' => ['required', Password::min(8)]]);
        $user->update(['password' => Hash::make($request->password)]);
        return back()->with('success', "Password reset for {$user->name}.");
    }

    public function destroyUser(User $user)
    {
        if ($user->id === auth()->id())
            return back()->with('error', 'You cannot delete your own account here.');
        $name = $user->name;
        $user->delete();
        return back()->with('success', "User {$name} deleted.");
    }

    // ── Shops CRUD ─────────────────────────────────────────────────────────
    public function shops()
    {
        $shops = Shop::with('owner')->withCount('bookings')->latest()->paginate(20);
        return view('admin.shops.index', compact('shops'));
    }

    public function toggleShop(Shop $shop)
    {
        $shop->update(['is_active' => !$shop->is_active]);
        $status = $shop->is_active ? 'activated' : 'suspended';
        return back()->with('success', "{$shop->name} {$status}.");
    }

    public function destroyShop(Shop $shop)
    {
        $name = $shop->name;
        $shop->delete();
        return back()->with('success', "Shop '{$name}' deleted.");
    }
}