<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class HomeServiceRequest extends Model
{
    protected $fillable = [
        'request_number','shop_id','customer_name','customer_phone',
        'customer_email','customer_address','customer_lat','customer_lng',
        'vehicle_make','vehicle_model','vehicle_plate',
        'problem_description','urgency','status',
        'requested_at','dispatched_at','notes','converted_to_booking_id',
    ];

    protected $casts = [
        'requested_at'  => 'datetime',
        'dispatched_at' => 'datetime',
    ];

    public function shop()    { return $this->belongsTo(Shop::class); }
    public function booking() { return $this->belongsTo(Booking::class, 'converted_to_booking_id'); }

    public static function generateNumber(int $shopId): string
    {
        $count = static::where('shop_id', $shopId)->count() + 1;
        return 'HSR-'.date('Y').'-'.str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}
