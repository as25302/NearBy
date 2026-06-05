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
    Schema::create('services', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('business_id');
        $table->string('name'); // "Haircut", "Personal Training", etc
        $table->text('description')->nullable();
        $table->decimal('price', 8, 2); // price with 2 decimals
        $table->integer('duration_minutes'); // how long the service takes
        $table->timestamps();
        
        $table->foreign('business_id')->references('id')->on('businesses')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::dropIfExists('services');
}
        
};
