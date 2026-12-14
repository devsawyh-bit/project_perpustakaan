<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Representasi peran pengguna pada sistem perpustakaan.
 */
#[Fillable(['name', 'slug'])]
class Role extends Model
{
    public const ADMIN = 'admin';

    public const PETUGAS = 'petugas';

    public const ANGGOTA = 'anggota';

    /**
     * Relasi ke daftar pengguna yang memiliki peran ini.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
