<?php

namespace Database\Factories;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'role_id' => fn () => $this->resolveRoleId(Role::ANGGOTA, 'Anggota'),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password123'),
            'is_active' => true,
            'must_change_password' => false,
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => [
            'role_id' => $this->resolveRoleId(Role::ADMIN, 'Admin'),
        ]);
    }

    public function petugas(): static
    {
        return $this->state(fn () => [
            'role_id' => $this->resolveRoleId(Role::PETUGAS, 'Petugas'),
        ]);
    }

    public function anggota(): static
    {
        return $this->state(fn () => [
            'role_id' => $this->resolveRoleId(Role::ANGGOTA, 'Anggota'),
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => [
            'is_active' => false,
        ]);
    }

    public function mustChangePassword(): static
    {
        return $this->state(fn () => [
            'must_change_password' => true,
        ]);
    }

    private function resolveRoleId(string $slug, string $name): int
    {
        return Role::query()->firstOrCreate(
            ['slug' => $slug],
            ['name' => $name]
        )->id;
    }
}
