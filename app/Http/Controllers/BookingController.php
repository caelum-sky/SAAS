<?php
namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\HomeServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class BookingController extends Controller
{
    private function shop(): ?\App\Models\Shop
    {
        return auth()->user()->shop;
    }

    private function requireShop(): \App\Models\Shop
    {
        $shop = $this->shop();
        if (!$shop) {
            abort(redirect()->route('shops.create')->with('info', 'Please set up your shop first.'));
        }
        return $shop;
    }

    public function index()
    {
        $shop = $this->shop();
        if (!$shop) return redirect()->route('shops.create')->with('info', 'Please set up your shop first.');

        $bookings = $shop->bookings()
            ->with(['customer', 'services'])
            ->latest('scheduled_at')
            ->paginate(20);

        return view('bookings.index', compact('bookings', 'shop'));
    }

    public function create()
    {
        $shop = $this->shop();
        if (!$shop) return redirect()->route('shops.create')->with('info', 'Please set up your shop first.');

        $customers = $shop->customers()->orderBy('name')->get();
        $services  = $shop->services()->with('category')->where('is_active', true)->get();
        $equipment = $shop->equipment()->where('is_active', true)->get();

        return view('bookings.create', compact('shop', 'customers', 'services', 'equipment'));
    }

    public function store(Request $request)
    {
        $shop = $this->shop();
        if (!$shop) return redirect()->route('shops.create');

        $data = $request->validate([
            'customer_id'       => 'required|exists:customers,id',
            'service_type'      => 'required|in:shop,home',
            'scheduled_at'      => 'required|date|after:now',
            'assigned_mechanic' => 'nullable|string',
            'notes'             => 'nullable|string',
            'customer_address'  => 'nullable|string',
            'home_service_fee'  => 'nullable|numeric|min:0',
            'service_ids'       => 'required|array|min:1',
            'service_ids.*'     => 'exists:services,id',
        ]);

        $booking = Booking::create([
            'booking_number'    => Booking::generateNumber($shop->id),
            'shop_id'           => $shop->id,
            'customer_id'       => $data['customer_id'],
            'service_type'      => $data['service_type'],
            'status'            => 'confirmed',
            'scheduled_at'      => $data['scheduled_at'],
            'assigned_mechanic' => $data['assigned_mechanic'] ?? null,
            'notes'             => $data['notes'] ?? null,
            'customer_address'  => $data['customer_address'] ?? null,
            'home_service_fee'  => $data['home_service_fee'] ?? 0,
        ]);

        $services = $shop->services()->whereIn('id', $data['service_ids'])->get();
        foreach ($services as $service) {
            $booking->services()->attach($service->id, [
                'quantity'   => $request->input("service_qty.{$service->id}", 1),
                'unit_price' => $service->price,
                'labor_cost' => $service->labor_cost,
            ]);
        }

        return redirect()->route('bookings.show', $booking)
            ->with('success', 'Booking ' . $booking->booking_number . ' created!');
    }

    public function show(Booking $booking)
    {
        $shop = $this->shop();
        if (!$shop || $booking->shop_id !== $shop->id) abort(403);
        $booking->load(['customer', 'services.category', 'equipment', 'invoice']);
        return view('bookings.show', compact('booking', 'shop'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $shop = $this->shop();
        if (!$shop || $booking->shop_id !== $shop->id) abort(403);
        $request->validate(['status' => 'required|in:pending,confirmed,in_progress,completed,cancelled']);

        $data = ['status' => $request->status];
        if ($request->status === 'in_progress') $data['started_at']   = now();
        if ($request->status === 'completed')   $data['completed_at'] = now();

        $booking->update($data);
        return back()->with('success', 'Status updated to ' . ucwords(str_replace('_', ' ', $request->status)) . '.');
    }

    public function fromHomeService(HomeServiceRequest $hsr)
    {
        $shop = $this->shop();
        if (!$shop || $hsr->shop_id !== $shop->id) abort(403);

        $customer = $shop->customers()->firstOrCreate(
            ['phone' => $hsr->customer_phone],
            [
                'name'          => $hsr->customer_name,
                'email'         => $hsr->customer_email,
                'vehicle_make'  => $hsr->vehicle_make,
                'vehicle_model' => $hsr->vehicle_model,
                'vehicle_plate' => $hsr->vehicle_plate,
            ]
        );

        return view('bookings.create', [
            'shop'             => $shop,
            'customers'        => $shop->customers()->orderBy('name')->get(),
            'services'         => $shop->services()->with('category')->where('is_active', true)->get(),
            'equipment'        => $shop->equipment()->where('is_active', true)->get(),
            'prefill_customer' => $customer,
            'prefill_hsr'      => $hsr,
        ]);
    }
}