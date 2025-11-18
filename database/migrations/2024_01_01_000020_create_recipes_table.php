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
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('instructions');
            $table->json('ingredients'); // Array of ingredients
            $table->integer('prep_time')->nullable(); // in minutes
            $table->integer('cook_time')->nullable(); // in minutes
            $table->integer('servings')->nullable();
            $table->string('difficulty')->nullable(); // easy, medium, hard
            $table->string('cuisine')->nullable();
            
            // Nutrition fields
            $table->decimal('calories', 8, 2)->nullable();
            $table->decimal('protein', 8, 2)->nullable(); // grams
            $table->decimal('carbs', 8, 2)->nullable(); // grams
            $table->decimal('fat', 8, 2)->nullable(); // grams
            $table->decimal('fiber', 8, 2)->nullable(); // grams
            $table->decimal('sugar', 8, 2)->nullable(); // grams
            $table->decimal('sodium', 8, 2)->nullable(); // mg
            
            $table->boolean('is_published')->default(false);
            $table->boolean('is_approved')->default(false);
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};

