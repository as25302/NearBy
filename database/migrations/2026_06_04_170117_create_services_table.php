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
        // Step 1: Build the table columns instantly without relational locks
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('business_id');
            $table->string('name'); 
            $table->text('description')->nullable();
            $table->decimal('price', 8, 2); 
            $table->integer('duration_minutes'); 
            $table->timestamps();
        });

        // Step 2: Apply the foreign key constraint safely
        Schema::table('services', function (Blueprint $table) {
            if (Schema::hasTable('businesses')) {
                $table->foreign('business_id')->references('id')->on('businesses')->onDelete('cascade');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
