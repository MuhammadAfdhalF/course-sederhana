<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('free_test_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('free_test_id')->constrained('free_tests')->onDelete('cascade');
            $table->string('participant_name')->nullable();
            $table->decimal('total_auto_score', 8, 2)->default(0);
            $table->decimal('total_manual_score', 8, 2)->default(0);
            $table->decimal('total_final_score', 8, 2)->default(0);
            $table->string('manual_check_status')->default('not_needed');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('free_test_attempts');
    }
};
