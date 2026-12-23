<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $mainCategories = [
            ['slug' => 'photovoltaique', 'name_ar' => 'الطاقة الشمسية', 'name_fr' => 'Photovoltaïque', 'sort_order' => 1],
            ['slug' => 'alarme', 'name_ar' => 'الإنذار', 'name_fr' => 'Alarme', 'sort_order' => 2],
            ['slug' => 'camera', 'name_ar' => 'كاميرات المراقبة', 'name_fr' => 'Caméra', 'sort_order' => 3],
            ['slug' => 'sono', 'name_ar' => 'الصوتيات', 'name_fr' => 'Sono', 'sort_order' => 4],
            ['slug' => 'portail', 'name_ar' => 'البوابات الآلية', 'name_fr' => 'Portail', 'sort_order' => 5],
            ['slug' => 'domotique', 'name_ar' => 'المنزل الذكي', 'name_fr' => 'Domotique', 'sort_order' => 6],
            ['slug' => 'eclairage', 'name_ar' => 'الإضاءة', 'name_fr' => 'Éclairage', 'sort_order' => 7],
            ['slug' => 'reseau', 'name_ar' => 'الشبكات', 'name_fr' => 'Réseau', 'sort_order' => 8],
        ];

        $catMap = [];
        foreach ($mainCategories as $cat) {
            $catMap[$cat['slug']] = Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        $subCategories = [
            ['slug' => 'onduleur', 'name_ar' => 'العاكس الكهربائي', 'name_fr' => 'Onduleur', 'parent' => 'photovoltaique', 'sort_order' => 1],
            ['slug' => 'panneaux', 'name_ar' => 'الألواح الشمسية', 'name_fr' => 'Panneaux', 'parent' => 'photovoltaique', 'sort_order' => 2],
            ['slug' => 'accessoire', 'name_ar' => 'الملحقات', 'name_fr' => 'Accessoire', 'parent' => 'photovoltaique', 'sort_order' => 3],
            ['slug' => 'cable', 'name_ar' => 'الكابلات', 'name_fr' => 'Câble', 'parent' => 'photovoltaique', 'sort_order' => 4],
            ['slug' => 'organes-protection', 'name_ar' => 'أجهزة الحماية', 'name_fr' => 'Organes de protection', 'parent' => 'photovoltaique', 'sort_order' => 5],
            ['slug' => 'batterie', 'name_ar' => 'البطاريات', 'name_fr' => 'Batterie', 'parent' => 'photovoltaique', 'sort_order' => 6],
            ['slug' => 'equipement', 'name_ar' => 'المعدات', 'name_fr' => 'Équipement', 'parent' => 'reseau', 'sort_order' => 1],
            ['slug' => 'cable-reseau', 'name_ar' => 'كابلات الشبكة', 'name_fr' => 'Câble Réseau', 'parent' => 'reseau', 'sort_order' => 2],
        ];

        foreach ($subCategories as $sub) {
            Category::updateOrCreate(
                ['slug' => $sub['slug']],
                [
                    'name_ar' => $sub['name_ar'],
                    'name_fr' => $sub['name_fr'],
                    'parent_id' => $catMap[$sub['parent']]->id,
                    'sort_order' => $sub['sort_order'],
                ]
            );
        }
    }
}
