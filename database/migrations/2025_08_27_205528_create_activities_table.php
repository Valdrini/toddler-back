<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateActivitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type'); // 'tracing', 'matching', 'quiz', 'coloring', etc.
            $table->string('content_type'); // 'letter', 'number', 'shape', 'color'
            $table->unsignedBigInteger('content_id'); // ID of the related content
            $table->text('description')->nullable();
            $table->json('instructions')->nullable(); // Step-by-step instructions
            $table->json('config')->nullable(); // Activity configuration
            $table->string('difficulty_level')->default('easy'); // easy, medium, hard
            $table->integer('estimated_duration')->default(60); // in seconds
            $table->integer('max_score')->default(100);
            $table->boolean('is_active')->default(true);
            $table->integer('order_index')->default(0);
            $table->json('metadata')->nullable(); // Additional data
            $table->timestamps();

            $table->index(['content_type', 'content_id']);
            $table->index(['type', 'difficulty_level']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('activities');
    }
}
