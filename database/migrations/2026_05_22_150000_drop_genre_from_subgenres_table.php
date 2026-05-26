<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('subgenres', 'genre')) {
            Schema::table('subgenres', function (Blueprint $table) {
                $table->dropColumn('genre');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('subgenres', 'genre')) {
            Schema::table('subgenres', function (Blueprint $table) {
                $table->string('genre')->nullable()->after('id');
            });
        }
    }
};
