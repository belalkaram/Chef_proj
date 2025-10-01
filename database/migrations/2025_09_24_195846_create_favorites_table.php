<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            $table->string('device_id');
            $table->unsignedBigInteger('recipe_id');
            $table->timestamp('created_at')->nullable();
            
            // Add foreign key constraint
            $table->foreign('recipe_id')->references('id')->on('recipes')->onDelete('cascade');
            
            // Add composite index
            $table->index(['device_id', 'recipe_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorites');
    }
};
