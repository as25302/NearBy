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
        // Step 1: Create the table and its columns immediately
        Schema::create('service_providers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('business_id');
            $table->string('name');
            $table->string('phone');
            $table->text('bio')->nullable();
            $table->timestamps();
        });

        // Step 2: Tie the foreign keys up inside a separate schema block
        // This stops MySQL from complaining if the referenced tables are processed later in the run!
        Schema::table('service_providers', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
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
        Schema::dropIfExists('service_providers');
    }
};

