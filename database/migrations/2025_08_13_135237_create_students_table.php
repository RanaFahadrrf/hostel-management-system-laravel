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
        Schema::create('students', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->string('password');
        $table->string('phone_number', 20)->nullable();
        $table->string('cnic', 20)->nullable();
        $table->enum('gender', ['male', 'female', 'other'])->nullable();
        $table->date('dob')->nullable();
        $table->text('address')->nullable();
        $table->string('city', 100)->nullable();
        $table->string('profile_image')->nullable();
        $table->timestamp('email_verified_at')->nullable();
        $table->enum('status', ['active', 'inactive', 'banned'])->default('active');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
