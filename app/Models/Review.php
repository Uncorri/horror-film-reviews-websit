<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    protected $table = 'reviews';

    protected $fillable = [
        'film_id', 'author_name', 'rating',
        'user_id',
        'rating_atmosphere', 'rating_visuals', 'rating_acting',
        'rating_scares', 'rating_story', 'rating_originality',
        'content', 'verdict', 'contains_spoilers', 'status',
    ];

    protected $casts = [
        'contains_spoilers' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function film(): BelongsTo
    {
        return $this->belongsTo(Film::class);
    }
}
