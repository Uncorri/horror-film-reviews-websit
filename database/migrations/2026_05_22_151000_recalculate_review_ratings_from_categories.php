<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('reviews')
            ->select([
                'id',
                'rating',
                'rating_atmosphere',
                'rating_visuals',
                'rating_acting',
                'rating_scares',
                'rating_story',
                'rating_originality',
            ])
            ->orderBy('id')
            ->chunkById(100, function ($reviews) {
                foreach ($reviews as $review) {
                    $criteria = collect([
                        $review->rating_atmosphere,
                        $review->rating_visuals,
                        $review->rating_acting,
                        $review->rating_scares,
                        $review->rating_story,
                        $review->rating_originality,
                    ])->filter(fn ($value) => $value !== null);

                    $value = $criteria->isNotEmpty()
                        ? $criteria->avg()
                        : $review->rating;

                    DB::table('reviews')
                        ->where('id', $review->id)
                        ->update([
                            'rating' => round(max(1, min(9.9, (float) $value)), 1),
                        ]);
                }
            });
    }

    public function down(): void
    {
    }
};
