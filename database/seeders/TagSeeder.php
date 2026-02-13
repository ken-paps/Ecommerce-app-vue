<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = ['Science', 'Technology', 'Environment', 'Business'];

        foreach ($tags as $tag) {
            Tag::create([
                'title' => $tag,
            ]);
        }
    }
}
