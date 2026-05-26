<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('genres')) {
            Schema::create('genres', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasColumn('subgenres', 'genre_id')) {
            Schema::table('subgenres', function (Blueprint $table) {
                $table->foreignId('genre_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('genres')
                    ->nullOnDelete();
            });
        }

        if (! Schema::hasColumn('films', 'genre_id')) {
            Schema::table('films', function (Blueprint $table) {
                $table->foreignId('genre_id')
                    ->nullable()
                    ->after('trailer_url')
                    ->constrained('genres')
                    ->nullOnDelete();
            });
        }

        $now = now();

        if (Schema::hasColumn('films', 'genre')) {
            $genreNames = DB::table('films')
                ->whereNotNull('genre')
                ->where('genre', '!=', '')
                ->distinct()
                ->pluck('genre');

            foreach ($genreNames as $genreName) {
                $slug = Str::slug($genreName);

                if ($slug === '') {
                    $slug = (string) Str::uuid();
                }

                DB::table('genres')->updateOrInsert(
                    ['slug' => $slug],
                    [
                        'name' => $genreName,
                        'description' => null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );

                $genreId = DB::table('genres')->where('slug', $slug)->value('id');

                DB::table('films')
                    ->where('genre', $genreName)
                    ->whereNull('genre_id')
                    ->update(['genre_id' => $genreId]);
            }
        }

        if (Schema::hasColumn('subgenres', 'genre_id')) {
            $subgenres = DB::table('subgenres')->select('id', 'name')->get();

            foreach ($subgenres as $subgenre) {
                $genreName = DB::table('films')
                    ->where('subgenre_id', $subgenre->id)
                    ->whereNotNull('genre')
                    ->value('genre');

                if (! $genreName) {
                    $genreName = 'Хорор';
                }

                $genreId = DB::table('genres')->where('name', $genreName)->value('id');

                if (! $genreId) {
                    DB::table('genres')->insert([
                        'name' => $genreName,
                        'slug' => Str::slug($genreName) ?: (string) Str::uuid(),
                        'description' => null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);

                    $genreId = DB::table('genres')->where('name', $genreName)->value('id');
                }

                DB::table('subgenres')
                    ->where('id', $subgenre->id)
                    ->update(['genre_id' => $genreId]);
            }
        }

        DB::table('films')
            ->where('poster_image', 'like', 'images/films/generated/%')
            ->update(['poster_image' => null]);

        DB::table('films')
            ->where('backdrop_image', 'like', 'images/films/generated/%')
            ->update(['backdrop_image' => null]);

        if (Schema::hasColumn('films', 'genre')) {
            Schema::table('films', function (Blueprint $table) {
                $table->dropColumn('genre');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('films', 'genre')) {
            Schema::table('films', function (Blueprint $table) {
                $table->string('genre')->nullable()->after('trailer_url');
            });
        }

        DB::table('films')
            ->leftJoin('genres', 'films.genre_id', '=', 'genres.id')
            ->update(['films.genre' => DB::raw('genres.name')]);

        if (Schema::hasColumn('films', 'genre_id')) {
            Schema::table('films', function (Blueprint $table) {
                $table->dropConstrainedForeignId('genre_id');
            });
        }

        if (Schema::hasColumn('subgenres', 'genre_id')) {
            Schema::table('subgenres', function (Blueprint $table) {
                $table->dropConstrainedForeignId('genre_id');
            });
        }

        Schema::dropIfExists('genres');
    }
};
