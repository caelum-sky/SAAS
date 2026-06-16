<?php
// ============================================================
// FILE: database/migrations/2024_01_01_000004_create_equipment_table.php
// ============================================================
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('category'); // 'tire', 'lift', 'diagnostic', 'hand_tool', 'pneumatic', 'safety', 'fluid'
            $table->string('brand')->nullable();
            $table->string('model_number')->nullable();
            $table->string('serial_number')->nullable();
            $table->integer('quantity')->default(1);
            $table->decimal('unit_cost', 10, 2)->default(0); // cost to use/charge per service
            $table->string('condition')->default('good'); // good, fair, needs_repair, out_of_service
            $table->date('purchased_at')->nullable();
            $table->date('last_maintained_at')->nullable();
            $table->date('next_maintenance_at')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('equipment'); }
};
