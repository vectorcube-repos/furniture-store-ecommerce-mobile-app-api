<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Color;
use App\Models\Material;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $furnitureImageUrls = [
            'https://picsum.photos/seed/sofa/600/400',
            'https://picsum.photos/seed/table/600/400',
            'https://picsum.photos/seed/chair/600/400',
            'https://picsum.photos/seed/bed/600/400',
            'https://picsum.photos/seed/desk/600/400',
        ];
        $products = [
            ['name' => 'Modern Sofa', 'price' => 1299.99, 'description' => 'Contemporary 3-seater sofa with clean lines and comfortable cushions.'],
            ['name' => 'Oak Dining Table', 'price' => 899.00, 'description' => 'Handcrafted solid oak table seating 6-8 people.'],
            ['name' => 'Leather Armchair', 'price' => 649.99, 'description' => 'Premium genuine leather armchair with tufted back.'],
            ['name' => 'Platform Bed Frame', 'price' => 599.00, 'description' => 'Minimalist platform bed with sturdy wooden slats.'],
            ['name' => 'Executive Office Chair', 'price' => 449.99, 'description' => 'Ergonomic office chair with lumbar support and adjustable arms.'],
            ['name' => 'Rattan Coffee Table', 'price' => 349.00, 'description' => 'Natural rattan coffee table with glass top.'],
            ['name' => 'Bookshelf Unit', 'price' => 279.99, 'description' => '5-tier bookshelf with adjustable shelves.'],
            ['name' => 'L-Shaped Sectional', 'price' => 1899.00, 'description' => 'Spacious L-shaped sectional with chaise lounge.'],
            ['name' => 'Metal Bar Stool', 'price' => 199.99, 'description' => 'Industrial style metal bar stool with padded seat.'],
            ['name' => 'Fabric Dining Chairs', 'price' => 179.00, 'description' => 'Set of 4 upholstered dining chairs.'],
            ['name' => 'Glass TV Stand', 'price' => 299.00, 'description' => 'Sleek TV stand with tempered glass shelves.'],
            ['name' => 'Kids Bunk Bed', 'price' => 749.00, 'description' => 'Safety-certified bunk bed with guard rails.'],
            ['name' => 'Patio Dining Set', 'price' => 549.99, 'description' => '4-piece outdoor dining set with chairs.'],
            ['name' => 'Accent Side Table', 'price' => 159.00, 'description' => 'Decorative side table with metal legs.'],
            ['name' => 'Dresser with Mirror', 'price' => 699.00, 'description' => '6-drawer dresser with matching mirror.'],
            ['name' => 'Sofa Bed', 'price' => 799.00, 'description' => 'Convertible sofa that expands into a queen bed.'],
            ['name' => 'Writing Desk', 'price' => 429.00, 'description' => 'Compact writing desk with drawer storage.'],
            ['name' => 'Wingback Chair', 'price' => 579.99, 'description' => 'Classic wingback chair with velvet upholstery.'],
            ['name' => 'Console Table', 'price' => 249.00, 'description' => 'Narrow entryway console with drawer.'],
            ['name' => 'Outdoor Lounge Chair', 'price' => 329.00, 'description' => 'Weather-resistant lounge chair for patio.'],
            ['name' => 'Nightstand', 'price' => 189.00, 'description' => 'Matching nightstand with single drawer.'],
            ['name' => 'Kitchen Island', 'price' => 1199.00, 'description' => 'Rolling kitchen island with storage and butcher block top.'],
            ['name' => 'Bean Bag Chair', 'price' => 99.99, 'description' => 'Extra large bean bag for kids room.'],
            ['name' => 'Display Cabinet', 'price' => 899.00, 'description' => 'Glass-front display cabinet for collectibles.'],
            ['name' => 'Bench with Storage', 'price' => 279.00, 'description' => 'Entryway bench with lift-up storage compartment.'],
        ];

        $categoryIds = Category::pluck('id')->toArray();
        $materialIds = Material::pluck('id')->toArray();
        $colorIds = Color::pluck('id')->toArray();

        foreach ($products as $index => $productData) {
            $product = Product::firstOrCreate(
                ['name' => $productData['name']],
                [
                    'status' => 1,
                    'price' => $productData['price'],
                    'description' => $productData['description'],
                ]
            );

            $product->categories()->sync(
                collect($categoryIds)->shuffle()->take(rand(1, 3))->values()->toArray()
            );
            $product->materials()->sync(
                collect($materialIds)->shuffle()->take(rand(1, 2))->values()->toArray()
            );
            $product->colors()->sync(
                collect($colorIds)->shuffle()->take(rand(1, 3))->values()->toArray()
            );

            if ($product->getMedia('photo')->isEmpty()) {
                try {
                    $imageUrl = $furnitureImageUrls[$index % count($furnitureImageUrls)];
                    $product->addMediaFromUrl($imageUrl)
                        ->toMediaCollection('photo');
                } catch (\Exception $e) {
                    $this->command->warn("Could not add image for product {$product->name}: {$e->getMessage()}");
                }
            }
        }
    }
}
