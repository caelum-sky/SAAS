<?php
// app/Http/Controllers/ShopRequiredTrait.php
// Include this trait in every shop-owner controller
namespace App\Http\Controllers;

trait ShopRequiredTrait
{
    /**
     * Get the authenticated user's shop, redirecting to setup if none exists.
     * Returns null only if you handle the redirect yourself.
     */
    protected function getShopOrRedirect(): ?\App\Models\Shop
    {
        $shop = auth()->user()->shop;

        if (!$shop) {
            return null;
        }

        return $shop;
    }
}