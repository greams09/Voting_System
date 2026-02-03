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
      Schema::create('voters', function (Blueprint $table) {
            $table->id();
            $table->string('voter_id')->unique();
            $table->string('fullname');
            $table->string('barcode')->unique();
            $table->enum('status',['not_voted','voted'])->default('not_voted');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voters');
    }
};
