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
        if (Schema::hasTable('candidates') && ! Schema::hasColumn('candidates', 'position')) {
            Schema::table('candidates', function (Blueprint $table) {
                $table->string('position')->nullable()->after('fullname');
            });

            // If position_id exists and positions table exists, populate position from positions.name
            if (Schema::hasColumn('candidates', 'position_id') && Schema::hasTable('positions')) {
                DB::statement('UPDATE candidates c JOIN positions p ON c.position_id = p.id SET c.position = p.name WHERE c.position IS NULL');
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('candidates') && Schema::hasColumn('candidates', 'position')) {
            Schema::table('candidates', function (Blueprint $table) {
                $table->dropColumn('position');
            });
        }
    }
};
