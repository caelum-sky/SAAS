<?php
namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CustomerController extends Controller
{
    private function shop(): ?\App\Models\Shop { return auth()->user()->shop; }

    public function index()
    {
        $shop = $this->shop();
        if (!$shop) return redirect()->route('shops.create')->with('info', 'Please set up your shop first.');

        $customers = $shop->customers()->withCount(['bookings','invoices'])->orderBy('name')->paginate(25);
        return view('customers.index', compact('shop', 'customers'));
    }

    public function create()
    {
        $shop = $this->shop();
        if (!$shop) return redirect()->route('shops.create');
        return view('customers.create', compact('shop'));
    }

    public function store(Request $request)
    {
        $shop = $this->shop();
        if (!$shop) return redirect()->route('shops.create');

        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'phone'         => 'required|string',
            'email'         => 'nullable|email',
            'address'       => 'nullable|string',
            'vehicle_make'  => 'nullable|string',
            'vehicle_model' => 'nullable|string',
            'vehicle_year'  => 'nullable|string',
            'vehicle_plate' => 'nullable|string',
            'vehicle_type'  => 'nullable|in:sedan,suv,motorcycle,truck,van,other',
            'notes'         => 'nullable|string',
        ]);
        $data['shop_id'] = $shop->id;
        Customer::create($data);
        return redirect()->route('customers.index')->with('success', 'Customer added.');
    }

    public function show(Customer $customer)
    {
        if ($customer->shop_id !== $this->shop()?->id) abort(403);
        $customer->load(['bookings.services', 'invoices']);
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        if ($customer->shop_id !== $this->shop()?->id) abort(403);
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        if ($customer->shop_id !== $this->shop()?->id) abort(403);
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'phone'         => 'required|string',
            'email'         => 'nullable|email',
            'address'       => 'nullable|string',
            'vehicle_make'  => 'nullable|string',
            'vehicle_model' => 'nullable|string',
            'vehicle_year'  => 'nullable|string',
            'vehicle_plate' => 'nullable|string',
            'vehicle_type'  => 'nullable|string',
            'notes'         => 'nullable|string',
        ]);
        $customer->update($data);
        return redirect()->route('customers.show', $customer)->with('success', 'Customer updated.');
    }

    public function destroy(Customer $customer)
    {
        if ($customer->shop_id !== $this->shop()?->id) abort(403);
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer removed.');
    }
}