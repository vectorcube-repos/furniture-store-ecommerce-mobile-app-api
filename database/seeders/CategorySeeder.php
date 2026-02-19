<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Living Room', 'status' => 1],
            ['name' => 'Bedroom', 'status' => 1],
            ['name' => 'Dining', 'status' => 1],
            ['name' => 'Office', 'status' => 1],
            ['name' => 'Outdoor', 'status' => 1],
            ['name' => 'Kids', 'status' => 1],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                ['status' => $category['status']]
            );
        }
    }
}
