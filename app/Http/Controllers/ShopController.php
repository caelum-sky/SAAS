<?php
namespace App\Http\Controllers;

use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;

class ShopController extends Controller
{
    public function create()
    {
        // If already has shop, redirect to edit
        if (auth()->user()->shop) {
            return redirect()->route('shops.edit');
        }
        return view('shops.create');
    }

    public function store(Request $request)
    {
        if (auth()->user()->shop) {
            return redirect()->route('dashboard');
        }

        $data = $request->validate([
            'name'                   => 'required|string|max:255',
            'address'                => 'required|string',
            'city'                   => 'required|string',
            'phone'                  => 'required|string',
            'email'                  => 'nullable|email',
            'description'            => 'nullable|string',
            'tax_id'                 => 'nullable|string',
            'tax_rate'               => 'nullable|numeric|min:0|max:100',
            'offers_home_service'    => 'boolean',
            'home_service_radius_km' => 'nullable|numeric|min:1',
        ]);

        $data['owner_id']             = auth()->id();
        $data['slug']                 = Str::slug($data['name']) . '-' . auth()->id();
        $data['offers_home_service']  = $request->boolean('offers_home_service');

        $shop = Shop::create($data);

        // Seed default categories
        foreach ([
            ['name' => 'Tire Services',       'icon' => '🚗', 'sort_order' => 1],
            ['name' => 'Automotive Repair',   'icon' => '🔧', 'sort_order' => 2],
            ['name' => 'Vehicle Diagnostics', 'icon' => '💻', 'sort_order' => 3],
            ['name' => 'Home Services',       'icon' => '🏠', 'sort_order' => 4],
            ['name' => 'Other Services',      'icon' => '⚙️', 'sort_order' => 5],
        ] as $cat) {
            $shop->categories()->create($cat);
        }

        return redirect()->route('dashboard')
            ->with('success', 'Shop created! Add your services and equipment to get started.');
    }

    public function edit()
    {
        $shop = auth()->user()->shop;
        if (!$shop) return redirect()->route('shops.create');
        return view('shops.edit', compact('shop'));
    }

    public function update(Request $request)
    {
        $shop = auth()->user()->shop;
        if (!$shop) return redirect()->route('shops.create');

        $data = $request->validate([
            'name'                   => 'required|string|max:255',
            'address'                => 'required|string',
            'city'                   => 'required|string',
            'phone'                  => 'required|string',
            'email'                  => 'nullable|email',
            'description'            => 'nullable|string',
            'tax_id'                 => 'nullable|string',
            'tax_rate'               => 'nullable|numeric|min:0|max:100',
            'offers_home_service'    => 'boolean',
            'home_service_radius_km' => 'nullable|numeric',
        ]);
        $data['offers_home_service'] = $request->boolean('offers_home_service');
        $shop->update($data);

        return back()->with('success', 'Shop settings saved.');
    }
}