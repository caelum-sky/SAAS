<?php
// ============================================================
// FILE: database/migrations/2024_01_01_000006_create_invoices_table.php
// ============================================================
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique(); // INV-2024-0001
            $table->foreignId('shop_id')->constrained()->cascadeOnDelete();
            $table->foreignId('booking_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('draft'); // draft | issued | paid | cancelled
            $table->string('payment_method')->nullable(); // cash | gcash | card | bank_transfer
            $table->date('issued_at')->nullable();
            $table->date('due_at')->nullable();
            $table->date('paid_at')->nullable();

            // Breakdown totals
            $table->decimal('subtotal_services', 10, 2)->default(0);
            $table->decimal('subtotal_labor', 10, 2)->default(0);
            $table->decimal('subtotal_equipment', 10, 2)->default(0);
            $table->decimal('subtotal_parts', 10, 2)->default(0);
            $table->decimal('home_service_fee', 10, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->string('discount_reason')->nullable();
            $table->decimal('tax_rate', 5, 2)->default(12.00);
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2)->default(0);

            $table->text('notes')->nullable();
            $table->string('receipt_path')->nullable(); // stored PDF path
            $table->timestamps();
        });

        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $table->string('type'); // service | labor | equipment | part | home_service_fee | discount
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('quantity')->default(1);
            $table->decimal('unit_price', 10, 2);
            $table->decimal('total_price', 10, 2);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('home_service_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_number')->unique(); // HSR-2024-0001
            $table->foreignId('shop_id')->constrained()->cascadeOnDelete();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('customer_email')->nullable();
            $table->text('customer_address');
            $table->decimal('customer_lat', 10, 7)->nullable();
            $table->decimal('customer_lng', 10, 7)->nullable();
            $table->string('vehicle_make')->nullable();
            $table->string('vehicle_model')->nullable();
            $table->string('vehicle_plate')->nullable();
            $table->text('problem_description');
            $table->string('urgency')->default('normal'); // normal | urgent | emergency
            $table->string('status')->default('pending'); // pending | accepted | dispatched | completed | cancelled
            $table->dateTime('requested_at')->nullable();
            $table->dateTime('dispatched_at')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('converted_to_booking_id')->nullable()->constrained('bookings')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_service_requests');
        Schema::dropIfExists('invoice_items');
        Schema::dropIfExists('invoices');
    }
};
