<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    /**
     * Seed akun demo per peran untuk lingkungan lokal/pengujian.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $accounts = [
            [
                'role_slug' => Role::ADMIN,
                'name' => 'Admin Perpustakaan',
                'email' => 'admin@perpustakaan.id',
                'password' => env('SEED_ADMIN_PASSWORD', 'password123'),
            ],
            [
                'role_slug' => Role::PETUGAS,
                'name' => 'Petugas Perpustakaan',
                'email' => 'petugas@perpustakaan.id',
                'password' => env('SEED_PETUGAS_PASSWORD', 'password123'),
            ],
            [
                'role_slug' => Role::ANGGOTA,
                'name' => 'Anggota Demo',
                'email' => 'anggota@perpustakaan.id',
                'password' => env('SEED_ANGGOTA_PASSWORD', 'password123'),
            ],
        ];

        foreach ($accounts as $account) {
            $roleId = Role::query()->where('slug', $account['role_slug'])->value('id');
            if (! $roleId) {
                continue;
            }

            $user = User::query()->updateOrCreate(
                ['email' => $account['email']],
                [
                    'role_id' => $roleId,
                    'name' => $account['name'],
                    'password' => Hash::make((string) $account['password']),
                    'is_active' => true,
                    'must_change_password' => false,
                ]
            );

            if ($account['role_slug'] === Role::ANGGOTA) {
                Member::query()->updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'member_code' => 'ANG-DEMO-0001',
                        'phone' => '081234567890',
                        'address' => 'Jl. Literasi No. 1, Jakarta',
                        'status' => Member::STATUS_ACTIVE,
                        'joined_at' => now()->toDateString(),
                        'expires_at' => now()->addYear()->toDateString(),
                    ]
                );
            }
        }
    }
}
