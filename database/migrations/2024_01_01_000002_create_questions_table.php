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

            // Stored as a string key (e.g. "binary", "single_choice") so new
            // types can be plugged in via the registry without ALTER TABLE.
            $table->string('type', 64);

            $table->longText('body')->nullable();          // rich text / HTML
            $table->string('image_path')->nullable();
            $table->string('video_url')->nullable();
            $table->unsignedInteger('marks')->default(1);
            $table->unsignedInteger('position')->default(0);

            // Used only by inline-answer types (number, text). Stored as text
            // so number_input and text_input can share the column.
            $table->text('correct_answer')->nullable();

            $table->timestamps();

            $table->index(['quiz_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
