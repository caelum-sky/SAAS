<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $fillable = [
        'shop_id','name','category','brand','model_number','serial_number',
        'quantity','unit_cost','condition','purchased_at',
        'last_maintained_at','next_maintenance_at','notes','is_active',
    ];

    protected $casts = [
        'unit_cost'           => 'decimal:2',
        'is_active'           => 'boolean',
        'purchased_at'        => 'date',
        'last_maintained_at'  => 'date',
        'next_maintenance_at' => 'date',
    ];

    public function shop() { return $this->belongsTo(Shop::class); }
}
