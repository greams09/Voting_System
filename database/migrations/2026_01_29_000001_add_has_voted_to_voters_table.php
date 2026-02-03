<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('voters', 'has_voted')) {
            Schema::table('voters', function (Blueprint $table) {
                $table->boolean('has_voted')->default(false)->after('status');
            });

            // Backfill existing rows: if status indicates voted, set has_voted = true
            try {
                DB::table('voters')->where('status', 'voted')->update(['has_voted' => true]);
            } catch (\Exception $e) {
                // If DB update fails during migration, continue; admin can run a manual backfill later.
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('voters', 'has_voted')) {
            Schema::table('voters', function (Blueprint $table) {
                $table->dropColumn('has_voted');
            });
        }
    }
};
