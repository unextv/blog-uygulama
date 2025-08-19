<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin kullanıcıyı bul veya oluştur
        $admin = User::where('role', 'admin')->first();

        if (!$admin) {
            $admin = User::create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'email_verified_at' => now(),
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]);
        }

        $categories = Category::all();

        $posts = [
            [
                'category_id' => $categories->where('slug_tr', 'teknoloji')->first()->id,
                'title_tr' => 'Laravel ile Modern Web Uygulamaları',
                'title_en' => 'Modern Web Applications with Laravel',
                'slug_tr' => 'laravel-ile-modern-web-uygulamalari',
                'slug_en' => 'modern-web-applications-with-laravel',
                'excerpt_tr' => 'Laravel framework kullanarak modern web uygulamaları nasıl geliştirilir?',
                'excerpt_en' => 'How to develop modern web applications using Laravel framework?',
                'content_tr' => '<p>Laravel, PHP\'nin en popüler web framework\'lerinden biridir. Modern web uygulamaları geliştirmek için güçlü araçlar sunar.</p><p>Bu yazıda Laravel\'in temel özelliklerini ve nasıl kullanılacağını öğreneceksiniz.</p>',
                'content_en' => '<p>Laravel is one of the most popular web frameworks for PHP. It provides powerful tools for developing modern web applications.</p><p>In this article, you will learn about Laravel\'s core features and how to use them.</p>',
                'meta_title_tr' => 'Laravel ile Modern Web Uygulamaları - Blog',
                'meta_title_en' => 'Modern Web Applications with Laravel - Blog',
                'meta_description_tr' => 'Laravel framework kullanarak modern web uygulamaları geliştirme rehberi.',
                'meta_description_en' => 'Guide to developing modern web applications using Laravel framework.',
                'tags' => ['laravel', 'php', 'web development'],
                'is_featured' => true,
            ],
            [
                'category_id' => $categories->where('slug_tr', 'yazilim')->first()->id,
                'title_tr' => 'JavaScript ile Frontend Geliştirme',
                'title_en' => 'Frontend Development with JavaScript',
                'slug_tr' => 'javascript-ile-frontend-gelistirme',
                'slug_en' => 'frontend-development-with-javascript',
                'excerpt_tr' => 'Modern JavaScript teknikleri ile etkili frontend geliştirme yöntemleri.',
                'excerpt_en' => 'Effective frontend development methods with modern JavaScript techniques.',
                'content_tr' => '<p>JavaScript, web geliştirmenin vazgeçilmez parçasıdır. Modern ES6+ özellikler ile daha etkili kod yazabilirsiniz.</p>',
                'content_en' => '<p>JavaScript is an indispensable part of web development. You can write more effective code with modern ES6+ features.</p>',
                'meta_title_tr' => 'JavaScript ile Frontend Geliştirme',
                'meta_title_en' => 'Frontend Development with JavaScript',
                'meta_description_tr' => 'JavaScript ile modern frontend geliştirme teknikleri.',
                'meta_description_en' => 'Modern frontend development techniques with JavaScript.',
                'tags' => ['javascript', 'frontend', 'es6'],
                'is_featured' => false,
            ],
            [
                'category_id' => $categories->where('slug_tr', 'web-tasarim')->first()->id,
                'title_tr' => 'Responsive Web Tasarım Prensipleri',
                'title_en' => 'Responsive Web Design Principles',
                'slug_tr' => 'responsive-web-tasarim-prensipleri',
                'slug_en' => 'responsive-web-design-principles',
                'excerpt_tr' => 'Tüm cihazlarda mükemmel görünen web siteleri nasıl tasarlanır?',
                'excerpt_en' => 'How to design websites that look perfect on all devices?',
                'content_tr' => '<p>Responsive web tasarım, web sitelerinin farklı cihazlarda uyumlu çalışmasını sağlar.</p>',
                'content_en' => '<p>Responsive web design ensures that websites work harmoniously on different devices.</p>',
                'meta_title_tr' => 'Responsive Web Tasarım Prensipleri',
                'meta_title_en' => 'Responsive Web Design Principles',
                'meta_description_tr' => 'Responsive web tasarım prensipleri ve uygulama yöntemleri.',
                'meta_description_en' => 'Responsive web design principles and implementation methods.',
                'tags' => ['responsive', 'css', 'web design'],
                'is_featured' => true,
            ],
        ];

        foreach ($posts as $postData) {
            Post::firstOrCreate(
                ['slug_tr' => $postData['slug_tr']],
                [
                    'user_id' => $admin->id,
                    'category_id' => $postData['category_id'],
                    'title_tr' => $postData['title_tr'],
                    'title_en' => $postData['title_en'],
                    'slug_en' => $postData['slug_en'],
                    'excerpt_tr' => $postData['excerpt_tr'],
                    'excerpt_en' => $postData['excerpt_en'],
                    'content_tr' => $postData['content_tr'],
                    'content_en' => $postData['content_en'],
                    'meta_title_tr' => $postData['meta_title_tr'],
                    'meta_title_en' => $postData['meta_title_en'],
                    'meta_description_tr' => $postData['meta_description_tr'],
                    'meta_description_en' => $postData['meta_description_en'],
                    'tags' => $postData['tags'],
                    'is_published' => true,
                    'is_featured' => $postData['is_featured'],
                    'published_at' => now(),
                    'view_count' => rand(50, 500),
                ]
            );
        }
    }
}
