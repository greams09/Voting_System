<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('positions')) {
            return;
        }

        if (!Schema::hasColumn('positions', 'sort_order')) {
            Schema::table('positions', function (Blueprint $table) {
                $table->integer('sort_order')->nullable()->after('status');
            });

            // Backfill sort_order using current id order
            $positions = DB::table('positions')->orderBy('id')->get();
            $i = 1;
            foreach ($positions as $p) {
                DB::table('positions')->where('id', $p->id)->update(['sort_order' => $i]);
                $i++;
            }
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('positions') || !Schema::hasColumn('positions', 'sort_order')) {
            return;
        }

        Schema::table('positions', function (Blueprint $table) {
            $table->dropColumn('sort_order');
        });
    }
};
