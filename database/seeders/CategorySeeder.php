<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name_tr' => 'Teknoloji',
                'name_en' => 'Technology',
                'slug_tr' => 'teknoloji',
                'slug_en' => 'technology',
                'description_tr' => 'Teknoloji ile ilgili yazılar',
                'description_en' => 'Technology related articles',
                'sort_order' => 1,
            ],
            [
                'name_tr' => 'Yazılım',
                'name_en' => 'Software',
                'slug_tr' => 'yazilim',
                'slug_en' => 'software',
                'description_tr' => 'Yazılım geliştirme ile ilgili yazılar',
                'description_en' => 'Software development related articles',
                'sort_order' => 2,
            ],
            [
                'name_tr' => 'Web Tasarım',
                'name_en' => 'Web Design',
                'slug_tr' => 'web-tasarim',
                'slug_en' => 'web-design',
                'description_tr' => 'Web tasarım ve UI/UX ile ilgili yazılar',
                'description_en' => 'Web design and UI/UX related articles',
                'sort_order' => 3,
            ],
            [
                'name_tr' => 'Mobil Uygulama',
                'name_en' => 'Mobile App',
                'slug_tr' => 'mobil-uygulama',
                'slug_en' => 'mobile-app',
                'description_tr' => 'Mobil uygulama geliştirme ile ilgili yazılar',
                'description_en' => 'Mobile app development related articles',
                'sort_order' => 4,
            ],
            [
                'name_tr' => 'Genel',
                'name_en' => 'General',
                'slug_tr' => 'genel',
                'slug_en' => 'general',
                'description_tr' => 'Genel konular hakkında yazılar',
                'description_en' => 'Articles about general topics',
                'sort_order' => 5,
            ],
        ];

        foreach ($categories as $categoryData) {
            Category::firstOrCreate(
                ['slug_tr' => $categoryData['slug_tr']],
                [
                    'name_tr' => $categoryData['name_tr'],
                    'name_en' => $categoryData['name_en'],
                    'slug_en' => $categoryData['slug_en'],
                    'description_tr' => $categoryData['description_tr'],
                    'description_en' => $categoryData['description_en'],
                    'is_active' => true,
                    'sort_order' => $categoryData['sort_order'],
                ]
            );
        }
    }
}
