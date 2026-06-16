<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    protected $fillable = [
        'owner_id','name','slug','logo','address','city','phone','email',
        'description','business_hours','is_active','offers_home_service',
        'home_service_radius_km','tax_id','tax_rate',
    ];

    protected $casts = [
        'business_hours'      => 'array',
        'is_active'           => 'boolean',
        'offers_home_service' => 'boolean',
        'tax_rate'            => 'decimal:2',
    ];

    public function owner()               { return $this->belongsTo(User::class, 'owner_id'); }
    public function categories()          { return $this->hasMany(ServiceCategory::class); }
    public function services()            { return $this->hasMany(Service::class); }
    public function equipment()           { return $this->hasMany(Equipment::class); }
    public function customers()           { return $this->hasMany(Customer::class); }
    public function bookings()            { return $this->hasMany(Booking::class); }
    public function invoices()            { return $this->hasMany(Invoice::class); }
    public function homeServiceRequests() { return $this->hasMany(HomeServiceRequest::class); }
}
