<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('films', function (Blueprint $table) {
            if (! Schema::hasColumn('films', 'release_date')) {
                $table->date('release_date')->nullable()->after('year');
            }

            if (! Schema::hasColumn('films', 'writers')) {
                $table->text('writers')->nullable()->after('director');
            }

            if (! Schema::hasColumn('films', 'cast_members')) {
                $table->text('cast_members')->nullable()->after('writers');
            }

            if (! Schema::hasColumn('films', 'studio')) {
                $table->string('studio')->nullable()->after('language');
            }
        });
    }

    public function down(): void
    {
        Schema::table('films', function (Blueprint $table) {
            foreach (['release_date', 'writers', 'cast_members', 'studio'] as $column) {
                if (Schema::hasColumn('films', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
