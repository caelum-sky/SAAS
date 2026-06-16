<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'shop_id','user_id','name','email','phone','address',
        'vehicle_make','vehicle_model','vehicle_year','vehicle_plate','vehicle_type','notes',
    ];

    public function shop()     { return $this->belongsTo(Shop::class); }
    public function user()     { return $this->belongsTo(User::class); }
    public function bookings() { return $this->hasMany(Booking::class); }
    public function invoices() { return $this->hasMany(Invoice::class); }

    public function vehicleLabel(): string
    {
        return trim(implode(' ', array_filter([
            $this->vehicle_year,
            $this->vehicle_make,
            $this->vehicle_model,
        ])));
    }
}
