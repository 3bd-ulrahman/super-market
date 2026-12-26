<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoryIds = Category::query()->pluck('id', 'slug');
        $categorySlugs = [
            'fruits-vegetables',
            'dairy-eggs',
            'bakery',
            'grocery-beverages',
            'meat-poultry',
            'frozen-foods',
            'sweets-snacks',
            'cleaning-supplies',
            'personal-care',
            'baby-supplies',
            'household-tools',
            'canned-foods',
            'oils-ghee',
            'spices',
            'tea-coffee',
            'pet-food',
        ];
        $units = ['١ كجم', '١ لتر', '٥٠٠ جم', 'قطعة'];

        foreach (range(1, 100) as $number) {
            $categorySlug = $categorySlugs[($number - 1) % count($categorySlugs)];

            Product::updateOrCreate(
                ['slug' => 'product-'.$number],
                [
                    'category_id' => $categoryIds[$categorySlug],
                    'name' => 'اسم المنتج',
                    'barcode' => '6221031'.str_pad((string) $number, 6, '0', STR_PAD_LEFT),
                    'unit' => $units[($number - 1) % count($units)],
                    'price' => 10 + (($number * 7) % 190),
                    'in_stock' => true,
                ],
            );
        }
    }
}
