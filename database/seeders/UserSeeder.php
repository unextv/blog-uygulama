<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin kullanıcısı oluştur (eğer yoksa)
        User::firstOrCreate(
            ['email' => 'admin@egegen.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('123456'),
                'role' => 'admin',
                'bio' => 'Site yöneticisi',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Editor kullanıcısı oluştur (eğer yoksa)
        User::firstOrCreate(
            ['email' => 'editor@egegen.com'],
            [
                'name' => 'Editor',
                'password' => Hash::make('123456'),
                'role' => 'editor',
                'bio' => 'İçerik editörü',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Normal kullanıcı oluştur (eğer yoksa)
        User::firstOrCreate(
            ['email' => 'user@egegen.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('123456'),
                'role' => 'user',
                'bio' => 'Test kullanıcısı',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
