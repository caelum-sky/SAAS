<?php
namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ServiceController extends Controller
{
    private function shop(): ?\App\Models\Shop { return auth()->user()->shop; }

    public function index()
    {
        $shop = $this->shop();
        if (!$shop) return redirect()->route('shops.create')->with('info', 'Please set up your shop first.');

        $categories = $shop->categories()->with(['services' => fn($q) => $q->orderBy('name')])->orderBy('sort_order')->get();
        return view('services.index', compact('shop', 'categories'));
    }

    public function create()
    {
        $shop = $this->shop();
        if (!$shop) return redirect()->route('shops.create');
        $categories = $shop->categories()->orderBy('name')->get();
        return view('services.create', compact('shop', 'categories'));
    }

    public function store(Request $request)
    {
        $shop = $this->shop();
        if (!$shop) return redirect()->route('shops.create');

        $data = $request->validate([
            'category_id'                => 'required|exists:service_categories,id',
            'name'                       => 'required|string|max:255',
            'description'                => 'nullable|string',
            'price'                      => 'required|numeric|min:0',
            'labor_cost'                 => 'nullable|numeric|min:0',
            'duration_minutes'           => 'nullable|integer|min:1',
            'available_for_home_service' => 'boolean',
        ]);
        $data['shop_id']                    = $shop->id;
        $data['available_for_home_service'] = $request->boolean('available_for_home_service');
        Service::create($data);
        return redirect()->route('services.index')->with('success', 'Service added.');
    }

    public function edit(Service $service)
    {
        if ($service->shop_id !== $this->shop()?->id) abort(403);
        $categories = $this->shop()->categories()->get();
        return view('services.edit', compact('service', 'categories'));
    }

    public function update(Request $request, Service $service)
    {
        if ($service->shop_id !== $this->shop()?->id) abort(403);
        $data = $request->validate([
            'category_id'                => 'required|exists:service_categories,id',
            'name'                       => 'required|string|max:255',
            'description'                => 'nullable|string',
            'price'                      => 'required|numeric|min:0',
            'labor_cost'                 => 'nullable|numeric|min:0',
            'duration_minutes'           => 'nullable|integer|min:1',
            'available_for_home_service' => 'boolean',
            'is_active'                  => 'boolean',
        ]);
        $data['available_for_home_service'] = $request->boolean('available_for_home_service');
        $data['is_active']                  = $request->boolean('is_active');
        $service->update($data);
        return redirect()->route('services.index')->with('success', 'Service updated.');
    }

    public function destroy(Service $service)
    {
        if ($service->shop_id !== $this->shop()?->id) abort(403);
        $service->delete();
        return redirect()->route('services.index')->with('success', 'Service deleted.');
    }
}