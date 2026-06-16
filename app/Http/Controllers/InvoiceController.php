<?php
namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class InvoiceController extends Controller
{
    private function shop(): ?\App\Models\Shop { return auth()->user()->shop; }

    public function index()
    {
        $shop = $this->shop();
        if (!$shop) return redirect()->route('shops.create')->with('info', 'Please set up your shop first.');

        $invoices = $shop->invoices()->with(['customer','booking'])->latest()->paginate(20);
        return view('invoices.index', compact('invoices', 'shop'));
    }

    public function create(Request $request)
    {
        $shop = $this->shop();
        if (!$shop) return redirect()->route('shops.create');

        $customers = $shop->customers()->orderBy('name')->get();
        $services  = $shop->services()->with('category')->where('is_active', true)->get();
        $equipment = $shop->equipment()->where('is_active', true)->get();
        $booking   = $request->booking_id ? $shop->bookings()->find($request->booking_id) : null;

        return view('invoices.create', compact('shop', 'customers', 'services', 'equipment', 'booking'));
    }

    public function store(Request $request)
    {
        $shop = $this->shop();
        if (!$shop) return redirect()->route('shops.create');

        $request->validate([
            'customer_id'        => 'required|exists:customers,id',
            'issued_at'          => 'required|date',
            'payment_method'     => 'nullable|string',
            'notes'              => 'nullable|string',
            'items'              => 'required|array|min:1',
            'items.*.type'       => 'required|in:service,labor,equipment,part,discount',
            'items.*.name'       => 'required|string',
            'items.*.quantity'   => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $invoice = Invoice::create([
            'invoice_number'   => Invoice::generateNumber($shop->id),
            'shop_id'          => $shop->id,
            'customer_id'      => $request->customer_id,
            'booking_id'       => $request->booking_id,
            'status'           => 'issued',
            'payment_method'   => $request->payment_method,
            'issued_at'        => $request->issued_at,
            'due_at'           => now()->addDays(7)->toDateString(),
            'tax_rate'         => $shop->tax_rate,
            'home_service_fee' => $request->home_service_fee ?? 0,
            'discount_amount'  => $request->discount_amount ?? 0,
            'discount_reason'  => $request->discount_reason,
            'notes'            => $request->notes,
        ]);

        foreach ($request->items as $idx => $item) {
            InvoiceItem::create([
                'invoice_id'  => $invoice->id,
                'type'        => $item['type'],
                'name'        => $item['name'],
                'description' => $item['description'] ?? null,
                'quantity'    => $item['quantity'],
                'unit_price'  => $item['unit_price'],
                'total_price' => $item['quantity'] * $item['unit_price'],
                'sort_order'  => $idx,
            ]);
        }

        $invoice->recalculate();
        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice created!');
    }

    public function show(Invoice $invoice)
    {
        $shop = $this->shop();
        if (!$shop || $invoice->shop_id !== $shop->id) abort(403);
        $invoice->load(['shop', 'customer', 'items', 'booking']);
        return view('invoices.show', compact('invoice'));
    }

    public function markPaid(Request $request, Invoice $invoice)
    {
        $shop = $this->shop();
        if (!$shop || $invoice->shop_id !== $shop->id) abort(403);
        $invoice->update([
            'status'         => 'paid',
            'paid_at'        => now()->toDateString(),
            'payment_method' => $request->payment_method ?? $invoice->payment_method,
        ]);
        return back()->with('success', 'Invoice marked as paid.');
    }

    public function downloadPdf(Invoice $invoice)
    {
        $shop = $this->shop();
        if (!$shop || $invoice->shop_id !== $shop->id) abort(403);
        $invoice->load(['shop', 'customer', 'items', 'booking']);

        $pdf = Pdf::loadView('invoices.receipt-pdf', compact('invoice'))
            ->setPaper('a4', 'portrait')
            ->setOptions(['defaultFont' => 'sans-serif', 'isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);

        return $pdf->download('Receipt-' . $invoice->invoice_number . '.pdf');
    }

    public function receipt(Invoice $invoice)
    {
        $shop = $this->shop();
        if (!$shop || $invoice->shop_id !== $shop->id) abort(403);
        $invoice->load(['shop', 'customer', 'items', 'booking']);
        return view('invoices.receipt-html', compact('invoice'));
    }

    public function fromBooking(Booking $booking)
    {
        $shop = $this->shop();
        if (!$shop || $booking->shop_id !== $shop->id) abort(403);

        if ($booking->invoice) return redirect()->route('invoices.show', $booking->invoice);

        $booking->load(['services', 'equipment', 'customer']);

        $invoice = Invoice::create([
            'invoice_number'   => Invoice::generateNumber($shop->id),
            'shop_id'          => $shop->id,
            'booking_id'       => $booking->id,
            'customer_id'      => $booking->customer_id,
            'status'           => 'draft',
            'issued_at'        => now()->toDateString(),
            'due_at'           => now()->addDays(7)->toDateString(),
            'tax_rate'         => $shop->tax_rate,
            'home_service_fee' => $booking->home_service_fee,
        ]);

        $order = 0;
        foreach ($booking->services as $svc) {
            InvoiceItem::create([
                'invoice_id'  => $invoice->id, 'type' => 'service',
                'name'        => $svc->name, 'description' => $svc->category->name ?? null,
                'quantity'    => $svc->pivot->quantity, 'unit_price' => $svc->pivot->unit_price,
                'total_price' => $svc->pivot->quantity * $svc->pivot->unit_price, 'sort_order' => $order++,
            ]);
            if ($svc->pivot->labor_cost > 0) {
                InvoiceItem::create([
                    'invoice_id'  => $invoice->id, 'type' => 'labor',
                    'name'        => 'Labor — ' . $svc->name, 'quantity' => 1,
                    'unit_price'  => $svc->pivot->labor_cost, 'total_price' => $svc->pivot->labor_cost, 'sort_order' => $order++,
                ]);
            }
        }
        foreach ($booking->equipment as $eq) {
            InvoiceItem::create([
                'invoice_id'  => $invoice->id, 'type' => 'equipment',
                'name'        => $eq->name . ' (usage)', 'quantity' => $eq->pivot->quantity_used,
                'unit_price'  => $eq->pivot->usage_cost, 'total_price' => $eq->pivot->quantity_used * $eq->pivot->usage_cost,
                'sort_order'  => $order++,
            ]);
        }

        $invoice->recalculate();
        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice generated from booking.');
    }
}