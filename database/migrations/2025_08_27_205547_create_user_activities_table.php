<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserActivitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('activity_id')->constrained()->onDelete('cascade');
            $table->foreignId('session_id')->nullable()->constrained('user_sessions')->onDelete('set null');
            $table->timestamp('started_at');
            $table->timestamp('completed_at')->nullable();
            $table->integer('duration')->nullable(); // in seconds
            $table->integer('score')->default(0);
            $table->integer('attempts')->default(1);
            $table->boolean('is_completed')->default(false);
            $table->json('answers')->nullable(); // User's answers/responses
            $table->json('performance_data')->nullable(); // Detailed performance metrics
            $table->text('feedback')->nullable(); // System or teacher feedback
            $table->timestamps();

            $table->index(['user_id', 'activity_id']);
            $table->index(['session_id', 'started_at']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_activities');
    }
}
