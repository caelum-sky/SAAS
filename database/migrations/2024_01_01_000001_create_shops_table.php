<?php
// ============================================================
// FILE: database/migrations/2024_01_01_000001_create_shops_table.php
// ============================================================
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // NOTE: Laravel Breeze already creates 'users' table with email_verified_at
        // Make sure your users table has: email_verified_at (timestamp, nullable)

        Schema::create('shops', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('logo')->nullable();
            $table->text('address');
            $table->string('city');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->text('description')->nullable();
            $table->json('business_hours')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('offers_home_service')->default(false);
            $table->decimal('home_service_radius_km', 8, 2)->nullable()->default(10.00);
            $table->string('tax_id')->nullable();
            $table->decimal('tax_rate', 5, 2)->default(12.00);
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('shops'); }
};
