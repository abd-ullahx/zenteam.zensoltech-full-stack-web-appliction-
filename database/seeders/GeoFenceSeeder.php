<?php

namespace Database\Seeders;

use App\Models\GeoFence;
use Illuminate\Database\Seeder;

class GeoFenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing geofences to avoid duplicates
        GeoFence::truncate();

        GeoFence::create([
            'name' => 'Main Office',
            'latitude' => 32.5067497,
            'longitude' => 74.5207180,
            'radius' => 50, // 50 meters
            'address' => 'Your Office Address Here',
            'is_active' => true,
        ]);

        $this->command->info('GeoFence for Main Office has been seeded successfully!');
    }
}
