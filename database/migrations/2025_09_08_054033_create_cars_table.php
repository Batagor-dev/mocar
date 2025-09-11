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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('slug')->unique();
            $table->string('name', 50);
            $table->string('phone', 15)->nullable();
            $table->foreignId('merek_id')->constrained('mereks')->cascadeOnDelete(); 
            $table->foreignId('type_id')->constrained('types')->cascadeOnDelete(); 
            $table->year('tahun');
            $table->decimal('price', 15, 2);
            $table->text('description');
            $table->json('images')->nullable();
            $table->text('keywords');
            $table->string('excerpt', 160);
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); 
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
