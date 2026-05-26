<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'is_admin')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('is_admin');
            });
        }

        if (Schema::hasColumn('films', 'subgenre')) {
            Schema::table('films', function (Blueprint $table) {
                $table->dropColumn('subgenre');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('users', 'is_admin')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_admin')->default(false)->after('password');
            });

            $adminRoleIds = DB::table('roles')
                ->where('slug', 'admin')
                ->pluck('id')
                ->all();

            if ($adminRoleIds !== []) {
                DB::table('users')
                    ->whereIn('role_id', $adminRoleIds)
                    ->update(['is_admin' => true]);
            }
        }

        if (! Schema::hasColumn('films', 'subgenre')) {
            Schema::table('films', function (Blueprint $table) {
                $table->string('subgenre')->nullable()->after('genre');
            });

            if (Schema::hasTable('subgenres') && Schema::hasColumn('films', 'subgenre_id')) {
                $subgenreMap = DB::table('subgenres')->pluck('name', 'id');

                foreach ($subgenreMap as $id => $name) {
                    DB::table('films')
                        ->where('subgenre_id', $id)
                        ->update(['subgenre' => $name]);
                }
            }
        }
    }
};
