<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserProgressTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('content_type'); // 'letter', 'number', 'shape', 'color'
            $table->unsignedBigInteger('content_id'); // ID of the content item
            $table->integer('attempts')->default(0);
            $table->integer('correct_attempts')->default(0);
            $table->integer('score')->default(0);
            $table->integer('best_score')->default(0);
            $table->boolean('is_completed')->default(false);
            $table->timestamp('first_attempt_at')->nullable();
            $table->timestamp('last_attempt_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->integer('time_spent')->default(0); // in seconds
            $table->json('performance_data')->nullable(); // Additional metrics
            $table->timestamps();

            $table->index(['user_id', 'content_type', 'content_id']);
            $table->unique(['user_id', 'content_type', 'content_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_progress');
    }
}
