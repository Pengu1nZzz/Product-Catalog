<?php

namespace Database\Seeders;

use App\Models\Category\Category;
use App\Models\Product\Product;
use App\Models\User\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
            ]
        );

        $categories = collect([
            [
                'name' => 'Smartphones',
                'description' => 'Phones and mobile devices',
            ],
            [
                'name' => 'Laptops',
                'description' => 'Portable computers',
            ],
            [
                'name' => 'Accessories',
                'description' => 'Cases, chargers, and peripherals',
            ],
        ])->map(fn (array $data) => Category::query()->firstOrCreate(['name' => $data['name']], $data));

        $smartphones = [
            ['name' => 'Samsung Galaxy S24', 'description' => 'Android flagship with 200MP camera and Snapdragon 8 Gen 3.', 'price' => 899.99],
            ['name' => 'Google Pixel 9', 'description' => 'Pure Android experience with advanced AI photography.', 'price' => 799.00],
            ['name' => 'OnePlus 12', 'description' => 'Fast-charging flagship with Hasselblad camera system.', 'price' => 699.99],
            ['name' => 'Xiaomi 14 Pro', 'description' => 'Premium smartphone with Leica optics and 120W charging.', 'price' => 749.99],
        ];

        $laptops = [
            ['name' => 'Dell XPS 15', 'description' => 'Professional laptop with OLED display and Intel Core i9.', 'price' => 1899.00],
            ['name' => 'Lenovo ThinkPad X1 Carbon', 'description' => 'Ultra-light business laptop with military-grade durability.', 'price' => 1699.00],
            ['name' => 'ASUS ROG Zephyrus G14', 'description' => 'Compact gaming laptop with RTX 4070 and AMD Ryzen 9.', 'price' => 1599.99],
            ['name' => 'HP Spectre x360', 'description' => 'Convertible 2-in-1 laptop with OLED touch display.', 'price' => 1399.00],
        ];

        $accessories = [
            ['name' => 'MagSafe Charger', 'description' => 'Wireless magnetic charger for iPhone with 15W fast charging.', 'price' => 39.99],
            ['name' => 'AirPods Pro 2', 'description' => 'Active noise cancellation earbuds with adaptive audio.', 'price' => 249.00],
            ['name' => 'Logitech MX Master 3S', 'description' => 'Precision wireless mouse with quiet clicks and 8K DPI.', 'price' => 99.99],
            ['name' => 'Anker 65W GaN Charger', 'description' => 'Compact 3-port GaN charger for laptops and phones.', 'price' => 45.99],
            ['name' => 'Samsung T7 Portable SSD', 'description' => 'Fast and slim 1TB USB 3.2 external solid state drive.', 'price' => 89.99],
        ];

        foreach ($smartphones as $data) {
            Product::query()->firstOrCreate(['name' => $data['name']], array_merge($data, ['category_id' => $categories[0]->id]));
        }

        foreach ($laptops as $data) {
            Product::query()->firstOrCreate(['name' => $data['name']], array_merge($data, ['category_id' => $categories[1]->id]));
        }

        foreach ($accessories as $data) {
            Product::query()->firstOrCreate(['name' => $data['name']], array_merge($data, ['category_id' => $categories[2]->id]));
        }
    }
}
