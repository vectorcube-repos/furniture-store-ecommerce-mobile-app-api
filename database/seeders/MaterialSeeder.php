<?php

namespace Database\Seeders;

use App\Models\Material;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $materials = [
            ['name' => 'Solid Wood', 'status' => 1],
            ['name' => 'Metal', 'status' => 1],
            ['name' => 'Leather', 'status' => 1],
            ['name' => 'Fabric', 'status' => 1],
            ['name' => 'Glass', 'status' => 1],
            ['name' => 'Rattan', 'status' => 1],
        ];

        foreach ($materials as $material) {
            Material::firstOrCreate(
                ['name' => $material['name']],
                ['status' => $material['status']]
            );
        }
    }
}
