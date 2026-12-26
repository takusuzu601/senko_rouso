<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 管理ログイン用アカウント(このアカウントのみ)
        // 認証情報は環境変数 ADMIN_EMAIL / ADMIN_PASSWORD から読み込む
        $email = config('admin.email');
        $password = config('admin.password');

        if (blank($email) || blank($password)) {
            $this->command?->warn('ADMIN_EMAIL / ADMIN_PASSWORD が未設定のため、管理アカウントは作成しませんでした。');
        } else {
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => config('admin.name'),
                    'password' => $password, // User モデルの hashed キャストでハッシュ化される
                ]
            );
        }

        $this->call(AnnouncementSeeder::class);
    }
}
