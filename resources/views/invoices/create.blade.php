{{-- resources/views/invoices/create.blade.php --}}
@extends('layouts.app')
@section('title', 'New Invoice')
@section('page-title', 'New Invoice')

@section('content')
<form method="POST" action="{{ route('invoices.store') }}" id="invoiceForm" class="space-y-6">
    @csrf

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left column: details --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Header info --}}
            <div class="bg-white rounded-xl border border-steel-200 p-6 space-y-4">
                <h3 class="font-semibold text-steel-700 text-sm uppercase tracking-wide">Invoice Details</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-steel-700 mb-1">Customer *</label>
                        <select name="customer_id" required
                            class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                            <option value="">Select customer…</option>
                            @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }} — {{ $customer->phone }}
                            </option>
                            @endforeach
                        </select>
                        <a href="{{ route('customers.create') }}" class="text-xs text-brand-500 hover:underline mt-1 inline-block">+ New customer</a>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-steel-700 mb-1">Issue Date *</label>
                        <input type="date" name="issued_at" value="{{ old('issued_at', now()->format('Y-m-d')) }}" required
                            class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-steel-700 mb-1">Payment Method</label>
                        <select name="payment_method"
                            class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                            <option value="">Select…</option>
                            <option value="cash">Cash</option>
                            <option value="gcash">GCash</option>
                            <option value="card">Credit/Debit Card</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="maya">Maya</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-steel-700 mb-1">Home Service Fee (₱)</label>
                        <input type="number" name="home_service_fee" value="{{ old('home_service_fee', 0) }}" step="0.01" min="0"
                            class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500"
                            oninput="recalculate()">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-steel-700 mb-1">Discount (₱)</label>
                        <input type="number" name="discount_amount" value="{{ old('discount_amount', 0) }}" step="0.01" min="0"
                            class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500"
                            oninput="recalculate()">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-steel-700 mb-1">Discount Reason</label>
                        <input type="text" name="discount_reason" value="{{ old('discount_reason') }}" placeholder="e.g. Senior, Loyalty"
                            class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-steel-700 mb-1">Notes</label>
                        <textarea name="notes" rows="2"
                            class="w-full border border-steel-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500"></textarea>
                    </div>
                </div>
            </div>

            {{-- Line Items --}}
            <div class="bg-white rounded-xl border border-steel-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-steel-700 text-sm uppercase tracking-wide">Line Items</h3>
                    <div class="flex gap-2">
                        @foreach(['service' => '⚙️ Service','labor' => '🔧 Labor','equipment' => '🛠️ Equipment','part' => '📦 Part','discount' => '🏷️ Discount'] as $type => $label)
                        <button type="button" onclick="addItem('{{ $type }}')"
                            class="text-xs bg-steel-100 hover:bg-steel-200 text-steel-700 px-2.5 py-1.5 rounded-lg transition-colors">
                            + {{ $label }}
                        </button>
                        @endforeach
                    </div>
                </div>

                {{-- Quick-add from catalog --}}
                <div class="mb-4 p-3 bg-blue-50 rounded-lg">
                    <div class="text-xs font-semibold text-blue-700 mb-2">Quick Add from Service Catalog</div>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($services->take(15) as $svc)
                        <button type="button"
                            onclick="addFromCatalog('{{ addslashes($svc->name) }}', {{ $svc->price }}, {{ $svc->labor_cost }}, '{{ addslashes($svc->category->name ?? '') }}')"
                            class="text-xs bg-white border border-blue-200 hover:border-blue-400 text-blue-700 px-2 py-1 rounded transition-colors">
                            {{ $svc->name }} — ₱{{ number_format($svc->price, 2) }}
                        </button>
                        @endforeach
                    </div>
                </div>

                <div id="lineItems" class="space-y-2">
                    {{-- Rows injected by JS --}}
                </div>

                <div id="noItems" class="text-sm text-steel-400 text-center py-6 border-2 border-dashed border-steel-200 rounded-lg">
                    Click the buttons above to add line items
                </div>
            </div>
        </div>

        {{-- Totals sidebar --}}
        <div class="space-y-4">
            <div class="bg-white rounded-xl border border-steel-200 p-5 sticky top-4">
                <h3 class="font-semibold text-steel-700 text-sm uppercase tracking-wide mb-4">Summary</h3>
                <div class="space-y-2 text-sm" id="summaryBox">
                    <div class="flex justify-between text-steel-500"><span>Services</span><span id="s_services">₱0.00</span></div>
                    <div class="flex justify-between text-steel-500"><span>Labor</span><span id="s_labor">₱0.00</span></div>
                    <div class="flex justify-between text-steel-500"><span>Equipment</span><span id="s_equipment">₱0.00</span></div>
                    <div class="flex justify-between text-steel-500"><span>Parts</span><span id="s_parts">₱0.00</span></div>
                    <div class="flex justify-between text-steel-500"><span>Home Service Fee</span><span id="s_hsf">₱0.00</span></div>
                    <div class="flex justify-between text-red-500"><span>Discount</span><span id="s_discount">-₱0.00</span></div>
                    <div class="flex justify-between text-steel-500 border-t border-steel-100 pt-2"><span>VAT ({{ $shop->tax_rate }}%)</span><span id="s_tax">₱0.00</span></div>
                    <div class="flex justify-between font-bold text-base border-t-2 border-steel-200 pt-2 mt-2">
                        <span>TOTAL</span>
                        <span id="s_total" class="text-brand-600 text-xl">₱0.00</span>
                    </div>
                </div>
                <button type="submit" class="w-full mt-5 bg-brand-500 hover:bg-brand-600 text-white py-3 rounded-lg font-semibold text-sm transition-colors">
                    Create Invoice
                </button>
            </div>
        </div>

    </div>
</form>

@push('scripts')
<script>
const TAX_RATE = {{ $shop->tax_rate }};
let itemCount = 0;

const typeColors = {
    service:   'border-blue-200 bg-blue-50/30',
    labor:     'border-orange-200 bg-orange-50/30',
    equipment: 'border-purple-200 bg-purple-50/30',
    part:      'border-teal-200 bg-teal-50/30',
    discount:  'border-red-200 bg-red-50/30',
};
const typeIcons = { service:'⚙️', labor:'🔧', equipment:'🛠️', part:'📦', discount:'🏷️' };

function addItem(type, name='', qty=1, price=0, desc='') {
    document.getElementById('noItems').classList.add('hidden');
    const i = itemCount++;
    const div = document.createElement('div');
    div.id = `item_${i}`;
    div.className = `grid grid-cols-12 gap-2 items-start p-3 rounded-lg border ${typeColors[type] || ''} text-sm`;
    div.innerHTML = `
        <input type="hidden" name="items[${i}][type]" value="${type}">
        <div class="col-span-4">
            <input type="text" name="items[${i}][name]" value="${name}" placeholder="${typeIcons[type]} Name *" required
                class="w-full border border-steel-200 rounded px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-brand-500">
            <input type="text" name="items[${i}][description]" value="${desc}" placeholder="Description (optional)"
                class="w-full border border-steel-200 rounded px-2 py-1 text-xs mt-1 focus:outline-none focus:ring-1 focus:ring-brand-500">
        </div>
        <div class="col-span-2">
            <input type="number" name="items[${i}][quantity]" value="${qty}" min="1" placeholder="Qty" required
                class="w-full border border-steel-200 rounded px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-brand-500"
                oninput="recalculate()">
        </div>
        <div class="col-span-3">
            <input type="number" name="items[${i}][unit_price]" value="${price}" min="0" step="0.01" placeholder="Unit Price" required
                class="w-full border border-steel-200 rounded px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-brand-500"
                oninput="recalculate()">
        </div>
        <div class="col-span-2 pt-1.5 text-xs font-semibold text-steel-700 item-total">₱0.00</div>
        <div class="col-span-1">
            <button type="button" onclick="removeItem(${i})" class="text-red-400 hover:text-red-600 text-base pt-1">✕</button>
        </div>
    `;
    document.getElementById('lineItems').appendChild(div);
    recalculate();
}

function removeItem(i) {
    document.getElementById(`item_${i}`)?.remove();
    if (!document.getElementById('lineItems').children.length)
        document.getElementById('noItems').classList.remove('hidden');
    recalculate();
}

function addFromCatalog(name, price, labor, catName) {
    addItem('service', name, 1, price, catName);
    if (labor > 0) addItem('labor', 'Labor — ' + name, 1, labor);
}

function fmt(n) { return '₱' + parseFloat(n||0).toLocaleString('en-PH', {minimumFractionDigits:2}); }

function recalculate() {
    const items = document.getElementById('lineItems').querySelectorAll('[id^=item_]');
    let totals = { service:0, labor:0, equipment:0, part:0, discount:0 };

    items.forEach(row => {
        const type  = row.querySelector('input[name$="[type]"]')?.value;
        const qty   = parseFloat(row.querySelector('input[name$="[quantity]"]')?.value) || 0;
        const price = parseFloat(row.querySelector('input[name$="[unit_price]"]')?.value) || 0;
        const total = qty * price;
        const totalEl = row.querySelector('.item-total');
        if (totalEl) totalEl.textContent = fmt(total);
        if (totals[type] !== undefined) totals[type] += total;
    });

    const hsf      = parseFloat(document.querySelector('[name=home_service_fee]')?.value) || 0;
    const disc     = parseFloat(document.querySelector('[name=discount_amount]')?.value) || 0;
    const subtotal = totals.service + totals.labor + totals.equipment + totals.part + hsf - disc;
    const tax      = subtotal * (TAX_RATE / 100);
    const total    = subtotal + tax;

    document.getElementById('s_services').textContent  = fmt(totals.service);
    document.getElementById('s_labor').textContent     = fmt(totals.labor);
    document.getElementById('s_equipment').textContent = fmt(totals.equipment);
    document.getElementById('s_parts').textContent     = fmt(totals.part);
    document.getElementById('s_hsf').textContent       = fmt(hsf);
    document.getElementById('s_discount').textContent  = '-' + fmt(disc);
    document.getElementById('s_tax').textContent       = fmt(tax);
    document.getElementById('s_total').textContent     = fmt(total);
}
</script>
@endpush
@endsection
