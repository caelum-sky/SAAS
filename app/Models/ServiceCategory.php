<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

// ── ServiceCategory ────────────────────────────────────────────────────────
// FILE: app/Models/ServiceCategory.php
class ServiceCategory extends Model
{
    protected $fillable = ['shop_id','name','icon','description','sort_order','is_active'];
    protected $casts    = ['is_active' => 'boolean'];

    public function shop()     { return $this->belongsTo(Shop::class); }
    public function services() { return $this->hasMany(Service::class, 'category_id'); }
}
