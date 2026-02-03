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
        if (! Schema::hasTable('candidates') || ! Schema::hasColumn('candidates', 'position_id')) {
            return;
        }

        // Drop existing foreign key if present, alter column to be nullable, then re-add FK
        try {
            Schema::table('candidates', function (Blueprint $table) {
                // using column-based drop; will use convention name
                $table->dropForeign(['position_id']);
            });
        } catch (\Exception $e) {
            // ignore if FK doesn't exist
        }

        // Alter column to nullable using raw SQL to avoid requiring doctrine/dbal
        DB::statement('ALTER TABLE `candidates` MODIFY `position_id` BIGINT UNSIGNED NULL');

        // Re-add foreign key if positions table exists
        if (Schema::hasTable('positions')) {
            try {
                Schema::table('candidates', function (Blueprint $table) {
                    $table->foreign('position_id')->references('id')->on('positions')->cascadeOnDelete();
                });
            } catch (\Exception $e) {
                // ignore if cannot add
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('candidates') || ! Schema::hasColumn('candidates', 'position_id')) {
            return;
        }

        try {
            Schema::table('candidates', function (Blueprint $table) {
                $table->dropForeign(['position_id']);
            });
        } catch (\Exception $e) {
            // ignore
        }

        // Make column NOT NULL (set default 0 temporarily if necessary)
        DB::statement('ALTER TABLE `candidates` MODIFY `position_id` BIGINT UNSIGNED NOT NULL');

        // Re-add foreign key
        if (Schema::hasTable('positions')) {
            try {
                Schema::table('candidates', function (Blueprint $table) {
                    $table->foreign('position_id')->references('id')->on('positions')->cascadeOnDelete();
                });
            } catch (\Exception $e) {
                // ignore
            }
        }
    }
};
