<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateColorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('colors', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // "red", "blue", etc.
            $table->string('hex_code'); // "#FF0000"
            $table->string('rgb_code')->nullable(); // "255,0,0"
            $table->string('audio_url')->nullable();
            $table->string('image_url')->nullable();
            $table->json('examples')->nullable(); // Real-world examples
            $table->json('activities')->nullable(); // Array of activity types
            $table->text('description')->nullable();
            $table->enum('category', ['primary', 'secondary', 'tertiary', 'neutral'])->default('primary');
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
        Schema::dropIfExists('colors');
    }
}
