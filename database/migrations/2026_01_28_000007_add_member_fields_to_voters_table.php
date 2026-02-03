<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        if (Schema::hasTable('voters')) {
            Schema::table('voters', function (Blueprint $table) {
                if (! Schema::hasColumn('voters', 'birth_date')) {
                    $table->date('birth_date')->nullable()->after('fullname');
                }
                if (! Schema::hasColumn('voters', 'sex')) {
                    $table->string('sex', 20)->nullable()->after('birth_date');
                }
                if (! Schema::hasColumn('voters', 'branch')) {
                    $table->string('branch')->nullable()->after('sex');
                }
                if (! Schema::hasColumn('voters', 'reg_type')) {
                    $table->string('reg_type')->nullable()->after('branch');
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('voters')) {
            Schema::table('voters', function (Blueprint $table) {
                if (Schema::hasColumn('voters', 'reg_type')) {
                    $table->dropColumn('reg_type');
                }
                if (Schema::hasColumn('voters', 'branch')) {
                    $table->dropColumn('branch');
                }
                if (Schema::hasColumn('voters', 'sex')) {
                    $table->dropColumn('sex');
                }
                if (Schema::hasColumn('voters', 'birth_date')) {
                    $table->dropColumn('birth_date');
                }
            });
        }
    }
};
