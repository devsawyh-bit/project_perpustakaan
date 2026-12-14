<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model akun pengguna (Admin, Petugas, dan Anggota).
 */
#[Fillable(['role_id', 'name', 'email', 'password', 'is_active', 'must_change_password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'must_change_password' => 'boolean',
        ];
    }

    /**
     * Relasi ke peran pengguna.
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Relasi ke profil anggota (khusus pengguna berperan anggota).
     */
    public function member(): HasOne
    {
        return $this->hasOne(Member::class);
    }

    /**
     * Periksa apakah pengguna memiliki salah satu slug peran yang diberikan.
     *
     * @param  string|array<int, string>  $slugs
     */
    public function hasRole(string|array $slugs): bool
    {
        $roleSlug = $this->role?->slug;

        if ($roleSlug === null) {
            return false;
        }

        return in_array($roleSlug, (array) $slugs, true);
    }

    /**
     * Periksa apakah pengguna adalah admin.
     */
    public function isAdmin(): bool
    {
        return $this->hasRole(Role::ADMIN);
    }

    /**
     * Periksa apakah pengguna berhak mengakses panel (admin atau petugas).
     */
    public function isStaff(): bool
    {
        return $this->hasRole([Role::ADMIN, Role::PETUGAS]);
    }

    /**
     * Periksa apakah pengguna adalah anggota.
     */
    public function isMember(): bool
    {
        return $this->hasRole(Role::ANGGOTA);
    }

    /**
     * Tentukan nama route dashboard tujuan sesuai peran pengguna.
     */
    public function dashboardRouteName(): string
    {
        if ($this->isStaff()) {
            return 'panel.dashboard';
        }

        return 'member.dashboard';
    }
}
