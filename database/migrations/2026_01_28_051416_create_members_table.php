<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('member_id')->unique()->nullable();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('suffix')->nullable();
            $table->enum('gender', ['male', 'female', 'other']);
            $table->date('birth_date');
            $table->string('contact_number');
            $table->string('email')->unique();
            $table->text('address');
            $table->string('city');
            $table->string('province');
            $table->string('zip_code');
            $table->string('membership_type');
            $table->date('date_joined');
            $table->enum('membership_status', ['active', 'inactive', 'suspended'])->default('active');
            $table->string('committee')->nullable();
            $table->string('position')->nullable();
            $table->string('profile_image')->nullable();
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_number')->nullable();
            $table->json('skills')->nullable();
            $table->json('interests')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('members');
    }
};