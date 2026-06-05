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
    Schema::create('businesses', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id'); // owner/admin
        $table->string('name');
        $table->string('category'); // hairdresser, trainer, massage, etc
        $table->string('city');
        $table->string('address');
        $table->string('phone');
        $table->text('description')->nullable();
        $table->timestamps();
        
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::dropIfExists('businesses');
}
    
};
