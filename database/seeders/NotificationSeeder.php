<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\User;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            $user->notifications()->create([
                'id' => (string) Str::uuid(),
                'type' => 'ArticlePublished',
                'data' => json_encode([
                    'message' => 'New article has been published!',
                ]),
                'read_at' => null,
            ]);
        }
    }
}
