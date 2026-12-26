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
            'خضار وفاكهة' => 'fruits-vegetables',
            'ألبان وبيض' => 'dairy-eggs',
            'مخبوزات' => 'bakery',
            'بقالة ومشروبات' => 'grocery-beverages',
            'لحوم ودواجن' => 'meat-poultry',
            'مجمدات' => 'frozen-foods',
            'حلويات وسناكس' => 'sweets-snacks',
            'منظفات' => 'cleaning-supplies',
            'العناية الشخصية' => 'personal-care',
            'مستلزمات الأطفال' => 'baby-supplies',
            'أدوات منزلية' => 'household-tools',
            'معلبات' => 'canned-foods',
            'زيوت وسمن' => 'oils-ghee',
            'توابل' => 'spices',
            'شاي وقهوة' => 'tea-coffee',
            'طعام الحيوانات' => 'pet-food',
        ];

        foreach ($categories as $name => $slug) {
            Category::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name],
            );
        }
    }
}
