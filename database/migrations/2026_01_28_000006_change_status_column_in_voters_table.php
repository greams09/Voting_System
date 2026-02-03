<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('voters') && Schema::hasColumn('voters', 'status')) {
            // Change enum to varchar to allow application status values like 'active'
            // Use raw SQL to avoid requiring doctrine/dbal.
            DB::statement("ALTER TABLE `voters` MODIFY `status` VARCHAR(20) NOT NULL DEFAULT 'active'");

            // Map legacy enum values to 'active' (voting-state separated by has_voted)
            DB::table('voters')->whereIn('status', ['not_voted','voted'])->update(['status' => 'active']);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('voters') && Schema::hasColumn('voters', 'status')) {
            // Attempt to revert to the old enum. Rows with unknown values will become 'not_voted'.
            DB::statement("ALTER TABLE `voters` MODIFY `status` ENUM('not_voted','voted') NOT NULL DEFAULT 'not_voted'");
            DB::table('voters')->whereNotIn('status', ['not_voted','voted'])->update(['status' => 'not_voted']);
        }
    }
};
