<?php
// database/migrations/2024_01_01_000007_add_vehicle_fields_to_users_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'vehicle_make'))  $table->string('vehicle_make')->nullable()->after('phone');
            if (!Schema::hasColumn('users', 'vehicle_model')) $table->string('vehicle_model')->nullable()->after('vehicle_make');
            if (!Schema::hasColumn('users', 'vehicle_year'))  $table->string('vehicle_year')->nullable()->after('vehicle_model');
            if (!Schema::hasColumn('users', 'vehicle_plate')) $table->string('vehicle_plate')->nullable()->after('vehicle_year');
            if (!Schema::hasColumn('users', 'vehicle_type'))  $table->string('vehicle_type')->nullable()->after('vehicle_plate');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['vehicle_make','vehicle_model','vehicle_year','vehicle_plate','vehicle_type']);
        });
    }
};