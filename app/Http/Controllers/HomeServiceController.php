<?php
namespace App\Http\Controllers;

use App\Models\HomeServiceRequest;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class HomeServiceController extends Controller
{
    private function shop(): ?\App\Models\Shop { return auth()->user()->shop; }

    public function index()
    {
        $shop = $this->shop();
        if (!$shop) return redirect()->route('shops.create')->with('info', 'Please set up your shop first.');

        $requests = $shop->homeServiceRequests()->latest()->paginate(20);
        return view('home-services.index', compact('shop', 'requests'));
    }

    public function publicForm(string $slug)
    {
        $shop = Shop::where('slug', $slug)->where('offers_home_service', true)->firstOrFail();
        return view('home-services.public-form', compact('shop'));
    }

    public function publicStore(Request $request, string $slug)
    {
        $shop = Shop::where('slug', $slug)->firstOrFail();
        $data = $request->validate([
            'customer_name'       => 'required|string',
            'customer_phone'      => 'required|string',
            'customer_email'      => 'nullable|email',
            'customer_address'    => 'required|string',
            'vehicle_make'        => 'nullable|string',
            'vehicle_model'       => 'nullable|string',
            'vehicle_plate'       => 'nullable|string',
            'problem_description' => 'required|string',
            'urgency'             => 'required|in:normal,urgent,emergency',
        ]);
        $data['shop_id']        = $shop->id;
        $data['request_number'] = HomeServiceRequest::generateNumber($shop->id);
        $data['status']         = 'pending';
        $data['requested_at']   = now();
        HomeServiceRequest::create($data);
        return back()->with('success', 'Your request has been submitted! We will contact you shortly.');
    }

    public function updateStatus(Request $request, HomeServiceRequest $hsr)
    {
        $shop = $this->shop();
        if (!$shop || $hsr->shop_id !== $shop->id) abort(403);
        $request->validate(['status' => 'required|in:pending,accepted,dispatched,completed,cancelled']);
        $data = ['status' => $request->status];
        if ($request->status === 'dispatched') $data['dispatched_at'] = now();
        $hsr->update($data);
        return back()->with('success', 'Request updated.');
    }
}