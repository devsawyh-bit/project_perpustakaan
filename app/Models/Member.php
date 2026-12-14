<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * Data keanggotaan perpustakaan yang terhubung dengan akun pengguna.
 */
#[Fillable(['user_id', 'member_code', 'phone', 'address', 'status', 'joined_at', 'expires_at'])]
class Member extends Model
{
    public const STATUS_ACTIVE = 'active';

    public const STATUS_INACTIVE = 'inactive';

    public const STATUS_SUSPENDED = 'suspended';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'joined_at' => 'date',
            'expires_at' => 'date',
        ];
    }

    /**
     * Akun pengguna pemilik keanggotaan ini.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Buat kode anggota unik dengan format ANG-YYYY-XXXXXX.
     */
    public static function generateUniqueCode(): string
    {
        $year = now()->format('Y');

        do {
            $code = sprintf('ANG-%s-%s', $year, Str::upper(Str::random(6)));
        } while (self::query()->where('member_code', $code)->exists());

        return $code;
    }
}
