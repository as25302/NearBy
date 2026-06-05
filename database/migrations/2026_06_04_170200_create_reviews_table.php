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
    Schema::create('reviews', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('booking_id');
        $table->unsignedBigInteger('client_id');
        $table->unsignedBigInteger('service_provider_id');
        $table->integer('rating'); // 1-5 stars
        $table->text('comment')->nullable();
        $table->timestamps();
        
        $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
        $table->foreign('client_id')->references('id')->on('users')->onDelete('cascade');
        $table->foreign('service_provider_id')->references('id')->on('service_providers')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::dropIfExists('reviews');
}
};
