<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('voters')) {
            Schema::table('voters', function (Blueprint $table) {
                if (! Schema::hasColumn('voters', 'email')) {
                    $table->string('email')->nullable()->unique()->after('fullname');
                }

                if (! Schema::hasColumn('voters', 'phone')) {
                    $table->string('phone')->nullable()->after('email');
                }

                if (! Schema::hasColumn('voters', 'course')) {
                    $table->string('course')->nullable()->after('phone');
                }

                if (! Schema::hasColumn('voters', 'year_level')) {
                    $table->unsignedTinyInteger('year_level')->nullable()->after('course');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('voters')) {
            Schema::table('voters', function (Blueprint $table) {
                if (Schema::hasColumn('voters', 'year_level')) {
                    $table->dropColumn('year_level');
                }

                if (Schema::hasColumn('voters', 'course')) {
                    $table->dropColumn('course');
                }

                if (Schema::hasColumn('voters', 'phone')) {
                    $table->dropColumn('phone');
                }

                if (Schema::hasColumn('voters', 'email')) {
                    // dropUnique needs index name; Laravel will generate one, so use the column drop
                    $table->dropColumn('email');
                }
            });
        }
    }
};
