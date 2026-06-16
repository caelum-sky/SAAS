<?php
// ============================================================
// FILE: app/Providers/AppServiceProvider.php
// ============================================================
namespace App\Providers;

use App\Models\Shop;
use App\Policies\ShopPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Register the Shop policy
        Gate::policy(Shop::class, ShopPolicy::class);

        // Enforce email verification globally for shop routes
        // (handled via 'verified' middleware in routes/web.php)
    }
}
