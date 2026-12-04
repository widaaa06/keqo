<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'mfa_type',
        'status',
        'last_active_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_active_at' => 'datetime',
    ];

    public const ADMIN_ROLES = ['Administrator', 'Admin'];

    public function isAdmin(): bool
    {
        return in_array($this->role, self::ADMIN_ROLES, true) && $this->status !== 'Suspended';
    }

    /** Hanya akun pengguna (bukan admin). */
    public function scopePengguna(Builder $q): Builder
    {
        return $q->where(fn ($w) => $w->whereNull('role')->orWhereNotIn('role', self::ADMIN_ROLES));
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'Active' => 'Aktif',
            'Invited' => 'Diundang',
            'Suspended' => 'Ditangguhkan',
            default => $this->status ?? 'Aktif',
        };
    }

    public function getStatusCssAttribute(): string
    {
        return match ($this->status) {
            'Active', null => 'ok',
            'Invited' => 'i',
            'Suspended' => 'bad',
            default => 'off',
        };
    }
}
