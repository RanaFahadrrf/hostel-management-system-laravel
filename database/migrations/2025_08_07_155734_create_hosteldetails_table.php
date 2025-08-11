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
        Schema::create('hosteldetails', function (Blueprint $table) {
            $table->id();
            $table->string('name');
              $table->decimal('latitude', 10, 8);
              $table->decimal('longitude', 11, 8);
            $table->string('city');
            $table->string('contact_no');
            $table->text('description');
            $table->enum('status', ['pending', 'approved']);
             $table->string('image');
             $table->string('otp_code')->nullable();
            $table->timestamp('otp_expires_at')->nullable();
            $table->foreignId('hostelowner_id')
                  ->referneces('id')
                  ->on('hostelownes')
                  ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hosteldetails');
    }
};
