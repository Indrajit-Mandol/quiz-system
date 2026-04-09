<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();

            /**
             * value stores the raw answer:
             *  - binary/single_choice  → option id as string e.g. "3"
             *  - multiple_choice       → JSON array of option ids e.g. "[3,5]"
             *  - number_input          → numeric string e.g. "42"
             *  - text_input            → free text
             */
            $table->text('value')->nullable();

            $table->boolean('is_correct')->default(false);
            $table->unsignedInteger('marks_awarded')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('answers');
    }
};
