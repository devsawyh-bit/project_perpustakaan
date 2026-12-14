<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Seed peran dasar sistem perpustakaan.
     */
    public function run(): void
    {
        $roles = [
            ['slug' => Role::ADMIN, 'name' => 'Admin'],
            ['slug' => Role::PETUGAS, 'name' => 'Petugas'],
            ['slug' => Role::ANGGOTA, 'name' => 'Anggota'],
        ];

        foreach ($roles as $role) {
            Role::query()->updateOrCreate(
                ['slug' => $role['slug']],
                ['name' => $role['name']]
            );
        }
    }
}
