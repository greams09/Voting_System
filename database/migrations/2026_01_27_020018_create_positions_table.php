<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('positions', function (Blueprint $table) {

            $table->id();

            $table->string('name')->unique();

            $table->text('description')->nullable();

            $table->unsignedInteger('max_vote')->default(1);

            $table->boolean('status')->default(1); // active/inactive

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('positions');
    }
};

