<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'role' => User::ROLE_ADMIN,
                'name' => config('portal.admin.name', 'Administrator'),
                'email' => config('portal.admin.email'),
                'password' => config('portal.admin.password'),
            ],
            [
                'role' => User::ROLE_EDITOR,
                'name' => config('portal.editor.name', 'Editor'),
                'email' => config('portal.editor.email'),
                'password' => config('portal.editor.password'),
            ],
        ];

        foreach ($accounts as $account) {
            if (blank($account['email']) || blank($account['password'])) {
                if ($this->command) {
                    $this->command->warn("Akun {$account['role']} dilewati karena variabel .env belum diisi.");
                }

                continue;
            }

            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make($account['password']),
                    'role' => $account['role'],
                    'email_verified_at' => now(),
                ],
            );
        }
    }
}
