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
        if (! Schema::hasTable('roles')) {
            Schema::create('roles', function (Blueprint $table) {
                $table->id();
                $table->string('slug')->unique();
                $table->string('name');
                $table->string('description')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('subgenres')) {
            Schema::create('subgenres', function (Blueprint $table) {
                $table->id();
                $table->string('genre')->nullable();
                $table->string('name');
                $table->string('slug')->unique();
                $table->timestamps();
            });
        }

        if (! Schema::hasColumn('users', 'role_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreignId('role_id')
                    ->nullable()
                    ->after('avatar_path')
                    ->constrained('roles')
                    ->nullOnDelete();
            });
        }

        if (! Schema::hasColumn('films', 'subgenre_id')) {
            Schema::table('films', function (Blueprint $table) {
                $table->foreignId('subgenre_id')
                    ->nullable()
                    ->after('genre')
                    ->constrained('subgenres')
                    ->nullOnDelete();
            });
        }

        $now = now();

        DB::table('roles')->upsert([
            [
                'slug' => 'admin',
                'name' => 'Адміністратор',
                'description' => 'Може керувати каталогом та модерувати рецензії.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'member',
                'name' => 'Користувач',
                'description' => 'Може створювати профіль і публікувати власні рецензії.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ], ['slug'], ['name', 'description', 'updated_at']);

        $adminRoleId = DB::table('roles')->where('slug', 'admin')->value('id');
        $memberRoleId = DB::table('roles')->where('slug', 'member')->value('id');

        if (Schema::hasColumn('users', 'is_admin')) {
            DB::table('users')
                ->whereNull('role_id')
                ->update([
                    'role_id' => DB::raw("CASE WHEN is_admin = 1 THEN {$adminRoleId} ELSE {$memberRoleId} END"),
                ]);
        } else {
            DB::table('users')->whereNull('role_id')->update(['role_id' => $memberRoleId]);
        }

        if (Schema::hasColumn('films', 'subgenre')) {
            $subgenres = DB::table('films')
                ->select('genre', 'subgenre')
                ->whereNotNull('subgenre')
                ->where('subgenre', '!=', '')
                ->distinct()
                ->get();

            foreach ($subgenres as $subgenre) {
                $slug = Str::slug(($subgenre->genre ?: 'horror') . '-' . $subgenre->subgenre);

                if ($slug === '') {
                    $slug = (string) Str::uuid();
                }

                DB::table('subgenres')->updateOrInsert(
                    ['slug' => $slug],
                    [
                        'genre' => $subgenre->genre,
                        'name' => $subgenre->subgenre,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );

                $subgenreId = DB::table('subgenres')->where('slug', $slug)->value('id');

                DB::table('films')
                    ->where('genre', $subgenre->genre)
                    ->where('subgenre', $subgenre->subgenre)
                    ->whereNull('subgenre_id')
                    ->update(['subgenre_id' => $subgenreId]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('films', 'subgenre_id')) {
            Schema::table('films', function (Blueprint $table) {
                $table->dropConstrainedForeignId('subgenre_id');
            });
        }

        if (Schema::hasColumn('users', 'role_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropConstrainedForeignId('role_id');
            });
        }

        Schema::dropIfExists('subgenres');
        Schema::dropIfExists('roles');
    }
};
