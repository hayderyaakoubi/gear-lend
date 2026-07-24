<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Item::truncate();

        $items = [
            [
                'name' => 'Sony A7 IV Mirrorless Camera',
                'category' => 'Cameras',
                'price_per_day' => 85.00,
                'description' => '33MP Full-Frame sensor with 4K 60p video.',
            ],
            [
                'name' => 'DJI Mavic 3 Pro Drone',
                'category' => 'Drones',
                'price_per_day' => 120.00,
                'description' => 'Triple-camera Hasselblad system with 43-min flight time.',
            ],
            [
                'name' => 'Rode Wireless PRO Kit',
                'category' => 'Audio',
                'price_per_day' => 35.00,
                'description' => '32-bit float onboard recording with dual transmitters.',
            ],
            [
                'name' => 'Aputure 300d II Light Kit',
                'category' => 'Lighting',
                'price_per_day' => 50.00,
                'description' => 'Powerful 5500K daylight-balanced LED video light.',
            ],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}


