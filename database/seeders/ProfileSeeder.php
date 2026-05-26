<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        $users = DB::table('users')->get();

        foreach ($users as $user) {
            DB::table('profiles')->insert([
                'user_id' => $user->id,
                'bio' => 'This is bio for ' . $user->name,
                'avatar' => null,
                'phone' => '059' . rand(1000000, 9999999),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
