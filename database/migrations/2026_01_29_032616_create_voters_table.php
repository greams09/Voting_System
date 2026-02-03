<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Avoid trying to create table if it already exists in this DB.
        if (!Schema::hasTable('voters')) {
            Schema::create('voters', function (Blueprint $table) {

                $table->id();

                $table->string('voter_id')->unique();

                $table->string('fullname');

                $table->string('barcode')->unique();

                $table->enum('status',['registered','voted'])
                      ->default('registered');

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('voters');
    }
};

