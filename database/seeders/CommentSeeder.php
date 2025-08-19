<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = Post::all();
        $users = User::all();

        $comments = [
            [
                'content' => 'Bu makale gerçekten çok faydalı olmuş. Teşekkür ederim!',
                'is_approved' => true,
            ],
            [
                'content' => 'Çok detaylı anlatım, emeğinize sağlık.',
                'is_approved' => true,
            ],
            [
                'content' => 'Bu konuda daha fazla bilgi paylaşır mısınız?',
                'is_approved' => true,
            ],
            [
                'content' => 'Harika bir yazı! Bookmark\'ladım.',
                'is_approved' => true,
            ],
            [
                'content' => 'Çok ilginç bir bakış açısı, farklı düşünmemi sağladı.',
                'is_approved' => true,
            ],
            [
                'content' => 'Bu bilgileri nasıl öğrenebilirim?',
                'is_approved' => false, // Onay bekleyen yorum
            ],
            [
                'content' => 'Excellent article! Very well explained.',
                'is_approved' => true,
            ],
            [
                'content' => 'Thank you for sharing this valuable information.',
                'is_approved' => true,
            ],
            [
                'content' => 'I have a question about this topic...',
                'is_approved' => false, // Onay bekleyen yorum
            ],
            [
                'content' => 'Great work! Looking forward to more articles.',
                'is_approved' => true,
            ],
        ];

        foreach ($posts as $post) {
            $commentCount = rand(0, 4);

            for ($i = 0; $i < $commentCount; $i++) {
                $commentData = $comments[array_rand($comments)];

                if (rand(1, 10) <= 7 && $users->count() > 0) {
                    Comment::create([
                        'post_id' => $post->id,
                        'user_id' => $users->random()->id,
                        'content' => $commentData['content'],
                        'is_approved' => $commentData['is_approved'],
                        'ip_address' => '127.0.0.1',
                        'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                        'created_at' => now()->subDays(rand(0, 30)),
                    ]);
                }
                else {
                    $guestNames = ['Ahmet Yılmaz', 'Ayşe Demir', 'Mehmet Kaya', 'Fatma Özkan', 'Ali Şahin', 'John Doe', 'Jane Smith', 'Emily Johnson'];
                    $guestEmails = ['ahmet@example.com', 'ayse@example.com', 'mehmet@example.com', 'fatma@example.com', 'ali@example.com', 'john@example.com', 'jane@example.com', 'emily@example.com'];

                    $randomIndex = array_rand($guestNames);

                    Comment::create([
                        'post_id' => $post->id,
                        'name' => $guestNames[$randomIndex],
                        'email' => $guestEmails[$randomIndex],
                        'content' => $commentData['content'],
                        'is_approved' => $commentData['is_approved'],
                        'ip_address' => '192.168.1.' . rand(1, 254),
                        'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                        'created_at' => now()->subDays(rand(0, 30)),
                    ]);
                }
            }
        }

        $this->command->info('Yorumlar başarıyla oluşturuldu!');
    }
}
