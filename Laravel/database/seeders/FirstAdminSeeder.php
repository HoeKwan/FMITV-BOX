<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FirstAdminSeeder extends Seeder
{
    private const DEFAULT_ADMIN_USERNAME = 'admin@fmitv.loc';
    private const DEFAULT_ADMIN_PASSWORD = 'admin123456';

    public function run(): void
    {
        $hasAdmin = User::query()->where('is_admin', 1)->exists();
        if ($hasAdmin) {
            return;
        }

        $username = self::DEFAULT_ADMIN_USERNAME;
        $password = self::DEFAULT_ADMIN_PASSWORD;

        $existsUser = User::query()->where('username', $username)->exists();
        if ($existsUser) {
            if ($this->command) {
                $this->command->warn("Init admin skipped: username already exists ({$username})");
            }
            return;
        }

        $now = now();
        User::query()->create([
            'username' => $username,
            'password' => Hash::make($password),
            'enable_time' => $now->format('Y-m-d'),
            'expire_time' => '2099-12-31',
            'reg_ip' => '127.0.0.1',
            'last_login' => 0,
            'is_admin' => 1,
            'status' => 1,
            'created_at' => $now->format('Y-m-d H:i:s'),
            'updated_at' => $now->format('Y-m-d H:i:s'),
        ]);

        if ($this->command) {
            $this->command->info("Init admin created: {$username}");
        }
    }
}

