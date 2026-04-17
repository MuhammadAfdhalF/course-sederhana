<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('free_test_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('free_test_id')->constrained('free_tests')->onDelete('cascade');
            $table->string('question_type');
            $table->text('question_text');
            $table->string('option_a')->nullable();
            $table->string('option_b')->nullable();
            $table->string('option_c')->nullable();
            $table->string('option_d')->nullable();
            $table->string('correct_option')->nullable();
            $table->integer('score_weight')->default(10);
            $table->integer('question_order')->default(1);
            $table->string('status')->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('free_test_questions');
    }
};
