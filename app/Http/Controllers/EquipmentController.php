<?php
namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class EquipmentController extends Controller
{
    private function shop(): ?\App\Models\Shop { return auth()->user()->shop; }

    public function index()
    {
        $shop = $this->shop();
        if (!$shop) return redirect()->route('shops.create')->with('info', 'Please set up your shop first.');

        $equipment = $shop->equipment()->orderBy('category')->orderBy('name')->paginate(30);
        return view('equipment.index', compact('shop', 'equipment'));
    }

    public function create()
    {
        $shop = $this->shop();
        if (!$shop) return redirect()->route('shops.create');
        return view('equipment.create', compact('shop'));
    }

    public function store(Request $request)
    {
        $shop = $this->shop();
        if (!$shop) return redirect()->route('shops.create');

        $data = $request->validate([
            'name'                => 'required|string|max:255',
            'category'            => 'required|in:tire,lift,diagnostic,hand_tool,pneumatic,safety,fluid,other',
            'brand'               => 'nullable|string',
            'model_number'        => 'nullable|string',
            'serial_number'       => 'nullable|string',
            'quantity'            => 'required|integer|min:1',
            'unit_cost'           => 'nullable|numeric|min:0',
            'condition'           => 'required|in:good,fair,needs_repair,out_of_service',
            'purchased_at'        => 'nullable|date',
            'last_maintained_at'  => 'nullable|date',
            'next_maintenance_at' => 'nullable|date',
            'notes'               => 'nullable|string',
        ]);
        $data['shop_id'] = $shop->id;
        Equipment::create($data);
        return redirect()->route('equipment.index')->with('success', 'Equipment added.');
    }

    public function edit(Equipment $equipment)
    {
        if ($equipment->shop_id !== $this->shop()?->id) abort(403);
        return view('equipment.edit', compact('equipment'));
    }

    public function update(Request $request, Equipment $equipment)
    {
        if ($equipment->shop_id !== $this->shop()?->id) abort(403);
        $data = $request->validate([
            'name'                => 'required|string|max:255',
            'category'            => 'required|string',
            'brand'               => 'nullable|string',
            'quantity'            => 'required|integer|min:1',
            'unit_cost'           => 'nullable|numeric|min:0',
            'condition'           => 'required|string',
            'purchased_at'        => 'nullable|date',
            'last_maintained_at'  => 'nullable|date',
            'next_maintenance_at' => 'nullable|date',
            'notes'               => 'nullable|string',
            'is_active'           => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $equipment->update($data);
        return redirect()->route('equipment.index')->with('success', 'Equipment updated.');
    }

    public function destroy(Equipment $equipment)
    {
        if ($equipment->shop_id !== $this->shop()?->id) abort(403);
        $equipment->delete();
        return redirect()->route('equipment.index')->with('success', 'Equipment removed.');
    }
}