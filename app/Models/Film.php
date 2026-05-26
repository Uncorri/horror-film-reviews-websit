<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Film extends Model
{
    use HasFactory;

    protected $table = 'films';

    protected $fillable = [
        'title',
        'original_title',
        'year',
        'release_date',
        'director',
        'writers',
        'cast_members',
        'country',
        'duration',
        'language',
        'studio',
        'poster_image',
        'backdrop_image',
        'trailer_url',
        'genre_id',
        'subgenre_id',
        'age_rating',
        'description',
        'plot_summary',
        'tagline',
        'status',
        'featured',
    ];

    protected $casts = [
        'featured' => 'boolean',
        'release_date' => 'date',
    ];

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class);
    }

    public function subgenre(): BelongsTo
    {
        return $this->belongsTo(Subgenre::class);
    }

    public function averageFor(string $field): ?float
    {
        $values = $this->reviews->pluck($field)->filter();

        if ($values->isEmpty()) {
            return null;
        }

        return $this->normalizeAggregate($values->avg());
    }

    public function averageRating(): ?float
    {
        if ($this->reviews->count() === 0) {
            return null;
        }

        return $this->normalizeAggregate($this->reviews->avg('rating'));
    }

    public function criteriaAverages(): array
    {
        $labels = [
            'rating_atmosphere' => 'Атмосфера',
            'rating_visuals' => 'Візуал',
            'rating_acting' => 'Гра акторів',
            'rating_scares' => 'Скрімери',
            'rating_story' => 'Сюжет',
            'rating_originality' => 'Оригінальність',
        ];

        $averages = [];

        foreach ($labels as $field => $label) {
            $values = $this->reviews->pluck($field)->filter();
            $averages[] = [
                'field' => $field,
                'label' => $label,
                'value' => $values->isEmpty() ? null : $this->normalizeAggregate($values->avg()),
            ];
        }

        return $averages;
    }

    public function getPosterUrlAttribute(): ?string
    {
        return $this->resolveAssetUrl($this->poster_image);
    }

    public function getBackdropUrlAttribute(): ?string
    {
        return $this->resolveAssetUrl($this->backdrop_image);
    }

    public function getTrailerEmbedUrlAttribute(): ?string
    {
        if (! $this->trailer_url) {
            return null;
        }

        if (Str::contains($this->trailer_url, 'youtube.com/embed')) {
            return $this->trailer_url;
        }

        if (preg_match('/(?:v=|youtu\.be\/)([^&]+)/', $this->trailer_url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        return $this->trailer_url;
    }

    public function getSubgenreLabelAttribute(): ?string
    {
        return $this->subgenre?->name;
    }

    public function getGenreLabelAttribute(): string
    {
        return $this->genre?->name ?? 'Хорор';
    }

    private function resolveAssetUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        return asset(ltrim($path, '/'));
    }

    private function normalizeAggregate(float $value): float
    {
        return round(max(1, min(9.9, $value)), 1);
    }
}
