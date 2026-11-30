<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // The base catalog is safe to re-run without replacing existing products.
        $catalog = [
            'meat' => ['Meat', [
                ['lamb-1kg', 'لحم غنم 1 كيلو', 'لحم غنم طازج، عبوة 1 كيلو', 12.50, 30],
            ]],
            'dairy' => ['Dairy', [
                ['karak-jameed-500g', 'جميد كركي 500 غرام', 'جميد كركي للمنسف، نصف كيلو', 5.50, 25],
                ['baladi-jameed-500g', 'جميد بلدي 500 غرام', 'جميد بلدي، نصف كيلو', 4.75, 20],
                ['yogurt-small', 'لبن صغير 200 غرام', 'لبن زبادي سادة، عبوة صغيرة', 0.40, 50],
            ]],
            'pantry' => ['Pantry', [
                ['rice-1kg', 'رز بسمتي 1 كيلو', 'أرز طويل الحبة، عبوة 1 كيلو', 1.80, 60],
                ['ghee-500g', 'سمنة بلدية 500 غرام', 'سمنة بلدية، نصف كيلو', 4.00, 20],
                ['almonds-100g', 'لوز 100 غرام', 'لوز للطبخ والتزيين', 1.50, 30],
                ['pine-nuts-100g', 'صنوبر 100 غرام', 'صنوبر للطبخ والتزيين', 3.50, 15],
                ['turkish-chocolate', 'شوكولاتة تركية بالحليب', 'لوح شوكولاتة تركية بالحليب 80 غرام', 1.25, 40],
            ]],
            'drinks' => ['Drinks', [
                ['rani-apple-200ml', 'عصير راني تفاح 200 مل', 'عصير تفاح من راني، عبوة صغيرة', 0.35, 70],
            ]],
            'fresh' => ['Fresh', [
                ['zucchini-1kg', 'كوسا 1 كيلو', 'كوسا طازجة، عبوة 1 كيلو', 0.75, 25],
            ]],
        ];
        foreach ($catalog as $slug => [$name, $products]) {
            $category = Category::firstOrCreate(['slug' => $slug], ['name' => $name]);
            foreach ($products as [$productSlug, $productName, $detail, $price, $stock]) {
                Product::firstOrCreate(['slug' => $productSlug], [
                    'category_id' => $category->id, 'name' => $productName,
                    'detail' => $detail, 'price' => $price, 'stock' => $stock,
                ]);
            }
        }
        $this->call(DemoSeeder::class);
    }
}
