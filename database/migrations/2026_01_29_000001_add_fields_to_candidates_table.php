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
        if (Schema::hasTable('candidates')) {
            Schema::table('candidates', function (Blueprint $table) {
                if (! Schema::hasColumn('candidates', 'email')) {
                    $table->string('email')->nullable()->after('photo');
                }
                if (! Schema::hasColumn('candidates', 'phone')) {
                    $table->string('phone')->nullable()->after('email');
                }
                if (! Schema::hasColumn('candidates', 'bio')) {
                    $table->text('bio')->nullable()->after('phone');
                }
                if (! Schema::hasColumn('candidates', 'department')) {
                    $table->string('department')->nullable()->after('bio');
                }
                if (! Schema::hasColumn('candidates', 'year_level')) {
                    $table->integer('year_level')->nullable()->after('department');
                }
                if (! Schema::hasColumn('candidates', 'campaign_slogan')) {
                    $table->string('campaign_slogan')->nullable()->after('year_level');
                }
                if (! Schema::hasColumn('candidates', 'platform')) {
                    // store platform as JSON/text
                    $table->json('platform')->nullable()->after('campaign_slogan');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('candidates')) {
            Schema::table('candidates', function (Blueprint $table) {
                if (Schema::hasColumn('candidates', 'platform')) {
                    $table->dropColumn('platform');
                }
                if (Schema::hasColumn('candidates', 'campaign_slogan')) {
                    $table->dropColumn('campaign_slogan');
                }
                if (Schema::hasColumn('candidates', 'year_level')) {
                    $table->dropColumn('year_level');
                }
                if (Schema::hasColumn('candidates', 'department')) {
                    $table->dropColumn('department');
                }
                if (Schema::hasColumn('candidates', 'bio')) {
                    $table->dropColumn('bio');
                }
                if (Schema::hasColumn('candidates', 'phone')) {
                    $table->dropColumn('phone');
                }
                if (Schema::hasColumn('candidates', 'email')) {
                    $table->dropColumn('email');
                }
            });
        }
    }
};
