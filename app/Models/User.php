<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'birth_year',
        'avatar_path',
        'role_id',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function isAdmin(): bool
    {
        return $this->role?->slug === 'admin';
    }

    public function roleLabel(): string
    {
        return $this->role?->name ?? ($this->isAdmin() ? 'Адміністратор' : 'Користувач');
    }

    public function criticStatusLabel(): string
    {
        $reviewsCount = $this->reviews()->where('status', 'published')->count();

        return match (true) {
            $reviewsCount >= 12 => 'Легенда жанру',
            $reviewsCount >= 7 => 'Досвідчений критик',
            $reviewsCount >= 3 => 'Активний критик',
            $reviewsCount >= 1 => 'Початківець критик',
            default => 'Новий голос',
        };
    }

    public function criticStatusClass(): string
    {
        $reviewsCount = $this->reviews()->where('status', 'published')->count();

        return match (true) {
            $reviewsCount >= 12 => 'status-badge--legend',
            $reviewsCount >= 7 => 'status-badge--pro',
            $reviewsCount >= 3 => 'status-badge--active',
            default => 'status-badge--new',
        };
    }

    public function getAvatarUrlAttribute(): ?string
    {
        if (! $this->avatar_path) {
            return null;
        }

        if (Str::startsWith($this->avatar_path, ['http://', 'https://'])) {
            return $this->avatar_path;
        }

        return asset(ltrim($this->avatar_path, '/'));
    }
}
