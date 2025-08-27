<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShapesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('shapes', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // "circle", "square", etc.
            $table->string('audio_url')->nullable();
            $table->string('image_url')->nullable();
            $table->json('properties')->nullable(); // sides, angles, etc.
            $table->json('examples')->nullable(); // Real-world examples
            $table->json('activities')->nullable(); // Array of activity types
            $table->text('description')->nullable();
            $table->string('color')->nullable(); // Default color for display
            $table->boolean('is_active')->default(true);
            $table->integer('order_index')->default(0);
            $table->json('metadata')->nullable(); // Additional data
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('shapes');
    }
}
