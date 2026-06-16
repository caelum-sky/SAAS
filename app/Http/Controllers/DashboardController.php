<?php
namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Shop;
use Illuminate\Routing\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Admin
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Customer
        if ($user->role === 'customer') {
            $shops = Shop::where('is_active', true)->get();
            $myBookings = Booking::whereHas('customer', fn($q) => $q->where('user_id', $user->id))
                ->with(['shop', 'services'])
                ->latest('scheduled_at')
                ->limit(10)->get();
            return view('dashboard.customer', compact('shops', 'myBookings'));
        }

        // Shop Owner — guard against no shop
        $shop = $user->shop;
        if (!$shop) {
            return redirect()->route('shops.create')
                ->with('info', 'Welcome! Set up your shop to get started.');
        }

        $today = now()->toDateString();
        $stats = [
            'bookings_today'    => $shop->bookings()->whereDate('scheduled_at', $today)->count(),
            'bookings_pending'  => $shop->bookings()->where('status', 'pending')->count(),
            'bookings_progress' => $shop->bookings()->where('status', 'in_progress')->count(),
            'invoices_unpaid'   => $shop->invoices()->where('status', 'issued')->count(),
            'revenue_today'     => $shop->invoices()->where('status', 'paid')->whereDate('paid_at', $today)->sum('total_amount'),
            'revenue_month'     => $shop->invoices()->where('status', 'paid')->whereMonth('paid_at', now()->month)->sum('total_amount'),
            'hsr_pending'       => $shop->homeServiceRequests()->where('status', 'pending')->count(),
            'total_customers'   => $shop->customers()->count(),
        ];
        $recentBookings = $shop->bookings()->with(['customer','services'])->latest('scheduled_at')->limit(5)->get();
        $recentInvoices = $shop->invoices()->with('customer')->latest()->limit(5)->get();
        $hsrPending     = $shop->homeServiceRequests()->where('status','pending')->latest()->limit(5)->get();

        return view('dashboard.index', compact('shop','stats','recentBookings','recentInvoices','hsrPending'));
    }
}