<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedSmallInteger('birth_year')->nullable()->after('email');
            $table->string('avatar_path')->nullable()->after('birth_year');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('film_id')->constrained('users')->nullOnDelete();
        });

        $users = DB::table('users')->select('id', 'name')->get();

        foreach ($users as $user) {
            DB::table('reviews')
                ->whereNull('user_id')
                ->where('author_name', $user->name)
                ->update(['user_id' => $user->id]);
        }
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['birth_year', 'avatar_path']);
        });
    }
};
