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
        Schema::create('hostelrooms', function (Blueprint $table) {
               $table->id();
            $table->string('room_no');
            $table->string('room_title');
            $table->string('room_type');
            $table->integer('room_rent');
            $table->enum('status', ['available', 'booked']);
            $table->foreignId('hosteldetail_id')
                  ->referneces('id')
                  ->on('hosteldetails')
                  ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hostelrooms');
    }
};
