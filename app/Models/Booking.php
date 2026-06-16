<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;










// ============================================================
// FILE: app/Models/Booking.php
// ============================================================
class Booking extends Model
{
    protected $fillable = [
        'booking_number', 'shop_id', 'customer_id', 'service_type', 'status',
        'scheduled_at', 'started_at', 'completed_at',
        'customer_address', 'customer_lat', 'customer_lng',
        'home_service_fee', 'notes', 'mechanic_notes', 'assigned_mechanic'
    ];

    protected $casts = [
        'scheduled_at'  => 'datetime',
        'started_at'    => 'datetime',
        'completed_at'  => 'datetime',
        'home_service_fee' => 'decimal:2',
    ];

    public function shop(): BelongsTo       { return $this->belongsTo(Shop::class); }
    public function customer(): BelongsTo   { return $this->belongsTo(Customer::class); }
    public function services()              { return $this->belongsToMany(Service::class, 'booking_services')
        ->withPivot('quantity', 'unit_price', 'labor_cost', 'notes')->withTimestamps(); }
    public function equipment()             { return $this->belongsToMany(Equipment::class, 'booking_equipment')
        ->withPivot('quantity_used', 'usage_cost', 'notes')->withTimestamps(); }
    public function invoice(): \Illuminate\Database\Eloquent\Relations\HasOne
        { return $this->hasOne(Invoice::class); }

    public function statusBadge(): string
    {
        return match($this->status) {
            'pending'     => '<span class="badge-yellow">Pending</span>',
            'confirmed'   => '<span class="badge-blue">Confirmed</span>',
            'in_progress' => '<span class="badge-orange">In Progress</span>',
            'completed'   => '<span class="badge-green">Completed</span>',
            'cancelled'   => '<span class="badge-red">Cancelled</span>',
            default       => $this->status,
        };
    }

    public static function generateNumber(int $shopId): string
    {
        $count = static::where('shop_id', $shopId)->count() + 1;
        return 'BK-' . date('Y') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}
