<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $regions = ['Africa', 'Americas', 'Asia', 'Europe', 'Rest of the World'];

        foreach ($regions as $region) {
            Region::create([
                'name' => $region,
            ]);
        }
    }
}
