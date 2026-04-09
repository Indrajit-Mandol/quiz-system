<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained()->cascadeOnDelete();

            /**
             * Question types:
             *  binary          - Yes/No or True/False
             *  single_choice   - One correct option from many
             *  multiple_choice - Multiple correct options
             *  number_input    - Numeric answer
             *  text_input      - Free-text answer
             */
            $table->string('type');

            $table->text('body');                    // Rich HTML / plain text
            $table->string('image_path')->nullable(); // Uploaded image
            $table->string('video_url')->nullable();  // YouTube / video URL

            $table->unsignedInteger('marks')->default(1);
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
