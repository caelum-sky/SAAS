<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'shop_id','category_id','name','description','price',
        'labor_cost','duration_minutes','available_for_home_service','is_active',
    ];

    protected $casts = [
        'price'                      => 'decimal:2',
        'labor_cost'                 => 'decimal:2',
        'available_for_home_service' => 'boolean',
        'is_active'                  => 'boolean',
    ];

    public function shop()     { return $this->belongsTo(Shop::class); }
    public function category() { return $this->belongsTo(ServiceCategory::class, 'category_id'); }
}
