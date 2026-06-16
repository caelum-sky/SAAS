<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'invoice_number','shop_id','booking_id','customer_id','status',
        'payment_method','issued_at','due_at','paid_at',
        'subtotal_services','subtotal_labor','subtotal_equipment','subtotal_parts',
        'home_service_fee','discount_amount','discount_reason',
        'tax_rate','tax_amount','total_amount','notes','receipt_path',
    ];

    protected $casts = [
        'issued_at'          => 'date',
        'due_at'             => 'date',
        'paid_at'            => 'date',
        'subtotal_services'  => 'decimal:2',
        'subtotal_labor'     => 'decimal:2',
        'subtotal_equipment' => 'decimal:2',
        'subtotal_parts'     => 'decimal:2',
        'home_service_fee'   => 'decimal:2',
        'discount_amount'    => 'decimal:2',
        'tax_rate'           => 'decimal:2',
        'tax_amount'         => 'decimal:2',
        'total_amount'       => 'decimal:2',
    ];

    public function shop()     { return $this->belongsTo(Shop::class); }
    public function booking()  { return $this->belongsTo(Booking::class); }
    public function customer() { return $this->belongsTo(Customer::class); }
    public function items()    { return $this->hasMany(InvoiceItem::class)->orderBy('sort_order'); }

    public static function generateNumber(int $shopId): string
    {
        $count = static::where('shop_id', $shopId)->count() + 1;
        return 'INV-'.date('Y').'-'.str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    public function recalculate(): void
    {
        $items = $this->items()->get();

        $this->subtotal_services  = $items->where('type','service')->sum('total_price');
        $this->subtotal_labor     = $items->where('type','labor')->sum('total_price');
        $this->subtotal_equipment = $items->where('type','equipment')->sum('total_price');
        $this->subtotal_parts     = $items->where('type','part')->sum('total_price');

        $subtotal = $this->subtotal_services
                  + $this->subtotal_labor
                  + $this->subtotal_equipment
                  + $this->subtotal_parts
                  + (float) $this->home_service_fee
                  - (float) $this->discount_amount;

        $this->tax_amount   = round($subtotal * ($this->tax_rate / 100), 2);
        $this->total_amount = $subtotal + $this->tax_amount;
        $this->save();
    }
}
