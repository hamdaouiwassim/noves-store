<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $mainCategories = [
            ['slug' => 'photovoltaique', 'name_ar' => 'الطاقة الشمسية', 'sort_order' => 1],
            ['slug' => 'alarme', 'name_ar' => 'الإنذار', 'sort_order' => 2],
            ['slug' => 'camera', 'name_ar' => 'كاميرات المراقبة', 'sort_order' => 3],
            ['slug' => 'sono', 'name_ar' => 'الصوتيات', 'sort_order' => 4],
            ['slug' => 'portail', 'name_ar' => 'البوابات الآلية', 'sort_order' => 5],
            ['slug' => 'domotique', 'name_ar' => 'المنزل الذكي', 'sort_order' => 6],
            ['slug' => 'eclairage', 'name_ar' => 'الإضاءة', 'sort_order' => 7],
            ['slug' => 'reseau', 'name_ar' => 'الشبكات', 'sort_order' => 8],
        ];

        $catMap = [];
        foreach ($mainCategories as $cat) {
            $catMap[$cat['slug']] = Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        $subCategories = [
            ['slug' => 'onduleur', 'name_ar' => 'العاكس الكهربائي', 'parent' => 'photovoltaique', 'sort_order' => 1],
            ['slug' => 'panneaux', 'name_ar' => 'الألواح الشمسية', 'parent' => 'photovoltaique', 'sort_order' => 2],
            ['slug' => 'accessoire', 'name_ar' => 'الملحقات', 'parent' => 'photovoltaique', 'sort_order' => 3],
            ['slug' => 'cable', 'name_ar' => 'الكابلات', 'parent' => 'photovoltaique', 'sort_order' => 4],
            ['slug' => 'organes-protection', 'name_ar' => 'أجهزة الحماية', 'parent' => 'photovoltaique', 'sort_order' => 5],
            ['slug' => 'batterie', 'name_ar' => 'البطاريات', 'parent' => 'photovoltaique', 'sort_order' => 6],
            ['slug' => 'equipement', 'name_ar' => 'المعدات', 'parent' => 'reseau', 'sort_order' => 1],
            ['slug' => 'cable-reseau', 'name_ar' => 'كابلات الشبكة', 'parent' => 'reseau', 'sort_order' => 2],
        ];

        foreach ($subCategories as $sub) {
            Category::updateOrCreate(
                ['slug' => $sub['slug']],
                [
                    'name_ar' => $sub['name_ar'],
                    'parent_id' => $catMap[$sub['parent']]->id,
                    'sort_order' => $sub['sort_order'],
                ]
            );
        }
    }
}
