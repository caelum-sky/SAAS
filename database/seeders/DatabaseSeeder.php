<?php
// ============================================================
// FILE: database/seeders/DatabaseSeeder.php
// ============================================================
namespace Database\Seeders;

use App\Models\User;
use App\Models\Shop;
use App\Models\ServiceCategory;
use App\Models\Service;
use App\Models\Equipment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create demo shop owner (email already verified)
        $owner = User::create([
            'name'              => 'Demo Owner',
            'email'             => 'demo@vulcanizingpro.com',
            'password'          => Hash::make('password'),
            'role'              => 'shop_owner',
            'email_verified_at' => now(),
        ]);

        $shop = Shop::create([
            'owner_id'               => $owner->id,
            'name'                   => 'Rodriguez Vulcanizing & Auto Repair',
            'slug'                   => 'rodriguez-vulcanizing-' . $owner->id,
            'address'                => '123 Rizal Avenue, Barangay Canelar',
            'city'                   => 'Zamboanga City',
            'phone'                  => '0917-123-4567',
            'email'                  => 'rodriguez.vulcanizing@gmail.com',
            'description'            => 'Complete vulcanizing and automotive repair shop serving Zamboanga City since 2010.',
            'tax_id'                 => '123-456-789-000',
            'tax_rate'               => 12.00,
            'is_active'              => true,
            'offers_home_service'    => true,
            'home_service_radius_km' => 10.00,
        ]);

        // ── Service Categories ─────────────────────────────────────
        $cats = [
            ['name' => 'Tire Services',       'icon' => '🚗', 'sort_order' => 1],
            ['name' => 'Automotive Repair',   'icon' => '🔧', 'sort_order' => 2],
            ['name' => 'Vehicle Diagnostics', 'icon' => '💻', 'sort_order' => 3],
            ['name' => 'Home Services',       'icon' => '🏠', 'sort_order' => 4],
            ['name' => 'Other Services',      'icon' => '⚙️', 'sort_order' => 5],
        ];
        $catMap = [];
        foreach ($cats as $cat) {
            $catMap[$cat['name']] = $shop->categories()->create($cat);
        }

        // ── Services ───────────────────────────────────────────────
        $services = [
            // Tire
            ['cat' => 'Tire Services', 'name' => 'Tire Mounting (per tire)',        'price' => 150, 'labor' => 50,  'min' => 30],
            ['cat' => 'Tire Services', 'name' => 'Wheel Balancing (per wheel)',      'price' => 120, 'labor' => 50,  'min' => 20],
            ['cat' => 'Tire Services', 'name' => 'Tubeless Tire Patching',           'price' => 100, 'labor' => 50,  'min' => 15, 'home' => true],
            ['cat' => 'Tire Services', 'name' => 'Tube-Type Tire Patching',          'price' => 80,  'labor' => 30,  'min' => 20, 'home' => true],
            ['cat' => 'Tire Services', 'name' => 'Tire Rotation (4 wheels)',         'price' => 200, 'labor' => 80,  'min' => 30],
            ['cat' => 'Tire Services', 'name' => 'Vulcanizing (Heat Press Repair)',  'price' => 150, 'labor' => 80,  'min' => 45, 'home' => true],
            ['cat' => 'Tire Services', 'name' => 'Tire Inflation Check',             'price' => 50,  'labor' => 0,   'min' => 5,  'home' => true],
            // Automotive
            ['cat' => 'Automotive Repair', 'name' => 'Oil Change (Regular)',         'price' => 250, 'labor' => 100, 'min' => 30],
            ['cat' => 'Automotive Repair', 'name' => 'Brake Pad Replacement',        'price' => 400, 'labor' => 200, 'min' => 60],
            ['cat' => 'Automotive Repair', 'name' => 'Battery Replacement',          'price' => 200, 'labor' => 80,  'min' => 20],
            ['cat' => 'Automotive Repair', 'name' => 'Spark Plug Replacement',       'price' => 300, 'labor' => 150, 'min' => 45],
            ['cat' => 'Automotive Repair', 'name' => 'Air Filter Replacement',       'price' => 150, 'labor' => 50,  'min' => 15],
            ['cat' => 'Automotive Repair', 'name' => 'Coolant Flush & Refill',       'price' => 350, 'labor' => 150, 'min' => 45],
            // Diagnostics
            ['cat' => 'Vehicle Diagnostics', 'name' => 'OBD-II Engine Scan',         'price' => 350, 'labor' => 150, 'min' => 30],
            ['cat' => 'Vehicle Diagnostics', 'name' => 'Electrical System Check',    'price' => 300, 'labor' => 150, 'min' => 40],
            ['cat' => 'Vehicle Diagnostics', 'name' => 'Full Vehicle Inspection',    'price' => 500, 'labor' => 200, 'min' => 60],
            // Home
            ['cat' => 'Home Services', 'name' => 'Home Tire Repair (Flatbed)',       'price' => 300, 'labor' => 150, 'min' => 60, 'home' => true],
            ['cat' => 'Home Services', 'name' => 'Emergency Roadside Assistance',    'price' => 500, 'labor' => 200, 'min' => 90, 'home' => true],
        ];

        foreach ($services as $svc) {
            $shop->services()->create([
                'category_id'                => $catMap[$svc['cat']]->id,
                'name'                       => $svc['name'],
                'price'                      => $svc['price'],
                'labor_cost'                 => $svc['labor'],
                'duration_minutes'           => $svc['min'],
                'available_for_home_service' => $svc['home'] ?? false,
                'is_active'                  => true,
            ]);
        }

        // ── Equipment ──────────────────────────────────────────────
        $equipment = [
            ['name' => 'Tire Changer',              'cat' => 'tire',       'brand' => 'Coats',    'qty' => 1, 'cost' => 0],
            ['name' => 'Wheel Balancer',             'cat' => 'tire',       'brand' => 'Coats',    'qty' => 1, 'cost' => 0],
            ['name' => 'Air Compressor (50L)',        'cat' => 'pneumatic',  'brand' => 'Ingersoll','qty' => 2, 'cost' => 0],
            ['name' => 'Vulcanizing Heat Press',     'cat' => 'tire',       'brand' => 'Generic',  'qty' => 2, 'cost' => 0],
            ['name' => 'Tire Spreader',               'cat' => 'tire',       'brand' => '',         'qty' => 1, 'cost' => 0],
            ['name' => 'Two-Post Vehicle Lift',       'cat' => 'lift',       'brand' => 'BendPak',  'qty' => 1, 'cost' => 0],
            ['name' => 'Scissor Lift',                'cat' => 'lift',       'brand' => '',         'qty' => 1, 'cost' => 0],
            ['name' => 'Hydraulic Floor Jack (3T)',   'cat' => 'lift',       'brand' => 'Snap-on',  'qty' => 2, 'cost' => 0],
            ['name' => 'Jack Stands (pair)',          'cat' => 'lift',       'brand' => '',         'qty' => 4, 'cost' => 0],
            ['name' => 'OBD-II Diagnostic Scanner',  'cat' => 'diagnostic', 'brand' => 'Launch',   'qty' => 1, 'cost' => 150],
            ['name' => 'Digital Multimeter',          'cat' => 'diagnostic', 'brand' => 'Fluke',    'qty' => 1, 'cost' => 0],
            ['name' => '1/2" Air Impact Wrench',      'cat' => 'pneumatic',  'brand' => 'Ingersoll','qty' => 2, 'cost' => 0],
            ['name' => 'Air Ratchet Set',             'cat' => 'pneumatic',  'brand' => '',         'qty' => 1, 'cost' => 0],
            ['name' => 'Angle Grinder',               'cat' => 'pneumatic',  'brand' => '',         'qty' => 2, 'cost' => 0],
            ['name' => 'Master Socket Set (metric)',  'cat' => 'hand_tool',  'brand' => 'Snap-on',  'qty' => 2, 'cost' => 0],
            ['name' => 'Combination Wrench Set',      'cat' => 'hand_tool',  'brand' => 'Stanley',  'qty' => 2, 'cost' => 0],
            ['name' => 'Torque Wrench',               'cat' => 'hand_tool',  'brand' => 'Snap-on',  'qty' => 2, 'cost' => 0],
            ['name' => 'Oil Drain Cart',              'cat' => 'fluid',      'brand' => '',         'qty' => 1, 'cost' => 0],
            ['name' => 'Coolant Exchanger',           'cat' => 'fluid',      'brand' => '',         'qty' => 1, 'cost' => 0],
            ['name' => 'Safety Goggles (set)',        'cat' => 'safety',     'brand' => '',         'qty' => 6, 'cost' => 0],
            ['name' => 'Heavy-Duty Gloves (pairs)',   'cat' => 'safety',     'brand' => '',         'qty' => 10,'cost' => 0],
            ['name' => 'Wheel Chocks (set)',          'cat' => 'safety',     'brand' => '',         'qty' => 4, 'cost' => 0],
        ];

        foreach ($equipment as $eq) {
            $shop->equipment()->create([
                'name'         => $eq['name'],
                'category'     => $eq['cat'],
                'brand'        => $eq['brand'],
                'quantity'     => $eq['qty'],
                'unit_cost'    => $eq['cost'],
                'condition'    => 'good',
                'purchased_at' => Carbon::now()->subMonths(rand(1, 24))->toDateString(),
                'is_active'    => true,
            ]);
        }

        $this->command->info('✅ Demo shop seeded!');
        $this->command->info('   Login: demo@vulcanizingpro.com / password');
    }
}
