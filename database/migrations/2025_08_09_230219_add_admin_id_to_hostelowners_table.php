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
        Schema::table('hostelowners', function (Blueprint $table) {
            // $table->foreignId('admin_id')
            //       ->references('id')
            //       ->on('admins')
            //       ->cascadeOnDelete();
             $table->unsignedBigInteger('admin_id')->nullable()->after('id');
    $table->foreign('admin_id')->references('id')->on('admins')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hostelowners', function (Blueprint $table) {
            //
        });
    }
};
