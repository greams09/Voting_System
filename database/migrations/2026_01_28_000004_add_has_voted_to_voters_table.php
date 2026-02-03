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
        if (Schema::hasTable('voters') && ! Schema::hasColumn('voters', 'has_voted')) {
            Schema::table('voters', function (Blueprint $table) {
                $table->boolean('has_voted')->default(false)->after('status');
            });

            // If status column exists and uses 'voted'/'not_voted', populate has_voted
            if (Schema::hasColumn('voters', 'status')) {
                DB::table('voters')->where('status', 'voted')->update(['has_voted' => true]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('voters') && Schema::hasColumn('voters', 'has_voted')) {
            Schema::table('voters', function (Blueprint $table) {
                $table->dropColumn('has_voted');
            });
        }
    }
};
