<?php
// app/Models/User.php — add vehicle fields to $fillable
namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'role',
        // Vehicle fields (for customers)
        'vehicle_make', 'vehicle_model', 'vehicle_year', 'vehicle_plate', 'vehicle_type',
        // Email verification
        'email_verified_at',
        'profile_photo_path',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    public function shop()          { return $this->hasOne(Shop::class, 'owner_id'); }
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isShopOwner(): bool { return $this->role === 'shop_owner'; }
    public function isCustomer(): bool  { return $this->role === 'customer'; }

    public function vehicleLabel(): string
    {
        return trim(implode(' ', array_filter([
            $this->vehicle_year,
            $this->vehicle_make,
            $this->vehicle_model,
        ])));
    }
}
