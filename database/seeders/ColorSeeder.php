<?php

namespace Database\Seeders;

use App\Models\Color;
use Illuminate\Database\Seeder;

class ColorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $colors = [
            ['name' => 'Black', 'color_code' => '#000000', 'status' => 1],
            ['name' => 'White', 'color_code' => '#FFFFFF', 'status' => 1],
            ['name' => 'Brown', 'color_code' => '#8B4513', 'status' => 1],
            ['name' => 'Gray', 'color_code' => '#808080', 'status' => 1],
            ['name' => 'Navy Blue', 'color_code' => '#000080', 'status' => 1],
            ['name' => 'Beige', 'color_code' => '#F5F5DC', 'status' => 1],
            ['name' => 'Oak', 'color_code' => '#C19A6B', 'status' => 1],
            ['name' => 'Walnut', 'color_code' => '#773F1A', 'status' => 1],
        ];

        foreach ($colors as $color) {
            Color::firstOrCreate(
                ['name' => $color['name']],
                [
                    'color_code' => $color['color_code'],
                    'status' => $color['status'],
                ]
            );
        }
    }
}
