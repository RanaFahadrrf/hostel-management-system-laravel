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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')
                  ->references('id')
                  ->on('students')
                  ->cascadeOnDelete();
            $table->foreignId('hostelroom_id')
                  ->references('id')
                  ->on('hostelrooms')
                  ->cascadeOnDelete();
            $table->foreignId('hosteldetail_id')
                  ->references('id')
                  ->on('hosteldetails')
                  ->cascadeOnDelete();
            $table->date('booking_date');
            $table->date('check_in_date');
            $table->date('check_out_date');
            $table->enum('status', ['pending', 'approved']);
            $table->decimal('amount_paid');
            $table->enum('payment_status', ['paid', 'unpaid' , 'partial']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
