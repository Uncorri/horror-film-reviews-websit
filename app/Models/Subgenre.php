<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subgenre extends Model
{
    use HasFactory;

    protected $fillable = [
        'genre_id',
        'name',
        'slug',
    ];

    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class);
    }

    public function films(): HasMany
    {
        return $this->hasMany(Film::class);
    }
}
