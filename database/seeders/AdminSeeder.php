<?php
// database/seeders/AdminSeeder.php
// Run with: php artisan db:seed --class=AdminSeeder
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin account
        User::updateOrCreate(
            ['email' => 'admin@vulcanizingpro.com'],
            [
                'name'              => 'Super Admin',
                'password'          => Hash::make('admin123'),
                'role'              => 'admin',
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('✅ Admin created!');
        $this->command->info('   Email:    admin@vulcanizingpro.com');
        $this->command->info('   Password: admin123');
        $this->command->warn('   ⚠️  Change this password after first login!');
    }
}
