<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add a status column if it doesn't already exist
        if (!Schema::hasColumn('positions', 'status')) {
            Schema::table('positions', function (Blueprint $table) {
                $table->boolean('status')->default(1)->after('max_vote');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('positions', 'status')) {
            Schema::table('positions', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};
