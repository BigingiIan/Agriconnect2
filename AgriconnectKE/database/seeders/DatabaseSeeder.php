<?php
// database/seeders/DatabaseSeeder.php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\Bid;
use App\Models\Order;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@farmmarket.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '+254700000000',
            'address' => 'Nairobi, Kenya',
            'latitude' => -1.2921,
            'longitude' => 36.8219
        ]);

        // Create farmers
        $farmer1 = User::create([
            'name' => 'John Farmer',
            'email' => 'farmer@farmmarket.com',
            'password' => Hash::make('password'),
            'role' => 'farmer',
            'phone' => '+254711111111',
            'address' => 'Kiambu, Kenya',
            'latitude' => -1.1710,
            'longitude' => 36.8350
        ]);

        $farmer2 = User::create([
            'name' => 'Jane Farm Owner',
            'email' => 'jane@farmmarket.com',
            'password' => Hash::make('password'),
            'role' => 'farmer',
            'phone' => '+254722222222',
            'address' => 'Thika, Kenya',
            'latitude' => -1.0331,
            'longitude' => 37.0693
        ]);

        // Create buyers
        $buyer1 = User::create([
            'name' => 'Mike Buyer',
            'email' => 'buyer@farmmarket.com',
            'password' => Hash::make('password'),
            'role' => 'buyer',
            'phone' => '+254733333333',
            'address' => 'Nairobi, Kenya',
            'latitude' => -1.2921,
            'longitude' => 36.8219
        ]);

        $buyer2 = User::create([
            'name' => 'Sarah Customer',
            'email' => 'sarah@farmmarket.com',
            'password' => Hash::make('password'),
            'role' => 'buyer',
            'phone' => '+254744444444',
            'address' => 'Nakuru, Kenya',
            'latitude' => -0.3031,
            'longitude' => 36.0800
        ]);

        // Create drivers
        $driver1 = User::create([
            'name' => 'David Driver',
            'email' => 'driver@farmmarket.com',
            'password' => Hash::make('password'),
            'role' => 'driver',
            'phone' => '+254755555555',
            'address' => 'Nairobi, Kenya',
            'latitude' => -1.2921,
            'longitude' => 36.8219,
            'is_available' => true
        ]);

        $driver2 = User::create([
            'name' => 'Grace Courier',
            'email' => 'grace@farmmarket.com',
            'password' => Hash::make('password'),
            'role' => 'driver',
            'phone' => '+254766666666',
            'address' => 'Nairobi, Kenya',
            'latitude' => -1.3000,
            'longitude' => 36.8000,
            'is_available' => true
        ]);

        // Create sample products
        $products = [
            [
                'farmer_id' => $farmer1->id,
                'name' => 'Fresh Organic Tomatoes',
                'description' => 'Freshly harvested organic tomatoes from our farm. Perfect for cooking and salads. Grown without pesticides.',
                'price' => 150.00,
                'quantity' => 100,
                'category' => 'vegetables',
                'accepts_bids' => true,
                'image' => null
            ],
            [
                'farmer_id' => $farmer1->id,
                'name' => 'Sweet Carrots',
                'description' => 'Sweet and crunchy organic carrots. Rich in vitamins and perfect for juices and cooking.',
                'price' => 200.00,
                'quantity' => 50,
                'category' => 'vegetables',
                'accepts_bids' => false,
                'image' => null
            ],
            [
                'farmer_id' => $farmer2->id,
                'name' => 'Hass Avocados',
                'description' => 'Fresh Hass avocados, perfect for guacamole or salads. Creamy texture and rich flavor.',
                'price' => 300.00,
                'quantity' => 80,
                'category' => 'fruits',
                'accepts_bids' => true,
                'image' => null
            ],
            [
                'farmer_id' => $farmer2->id,
                'name' => 'Ripe Mangoes',
                'description' => 'Sweet and juicy mangoes from our orchard. Perfect for eating fresh or making smoothies.',
                'price' => 250.00,
                'quantity' => 60,
                'category' => 'fruits',
                'accepts_bids' => true,
                'image' => null
            ],
            [
                'farmer_id' => $farmer1->id,
                'name' => 'Fresh Kale',
                'description' => 'Organic kale packed with nutrients. Great for salads, smoothies, and cooking.',
                'price' => 120.00,
                'quantity' => 75,
                'category' => 'vegetables',
                'accepts_bids' => true,
                'image' => null
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Create sample bids
        Bid::create([
            'product_id' => 1,
            'buyer_id' => $buyer1->id,
            'amount' => 130.00,
            'status' => 'pending'
        ]);

        Bid::create([
            'product_id' => 3,
            'buyer_id' => $buyer2->id,
            'amount' => 280.00,
            'status' => 'pending'
        ]);

        // Create driver locations
        \App\Models\DriverLocation::create([
            'driver_id' => $driver1->id,
            'latitude' => -1.2921,
            'longitude' => 36.8219,
            'location_updated_at' => now()
        ]);

        \App\Models\DriverLocation::create([
            'driver_id' => $driver2->id,
            'latitude' => -1.3000,
            'longitude' => 36.8000,
            'location_updated_at' => now()
        ]);

        $this->command->info('✅ Sample data seeded successfully!');
        $this->command->info('👤 Admin Login: admin@farmmarket.com / password');
        $this->command->info('👨‍🌾 Farmer Login: farmer@farmmarket.com / password');
        $this->command->info('👨‍💼 Buyer Login: buyer@farmmarket.com / password');
        $this->command->info('🚚 Driver Login: driver@farmmarket.com / password');
    }
}