<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('risk_scores', function (Blueprint $table) {
            $table->id('score_id');
            $table->foreignId('student_id')->constrained('students', 'student_id')->cascadeOnDelete();
            $table->date('score_date');
            $table->decimal('risk_value', 4, 2); // 0.00 - 1.00
            $table->enum('risk_tier', ['low', 'moderate', 'high']); // final classification
            $table->enum('rule_tier', ['low', 'moderate', 'high'])->nullable(); // rule engine's output
            $table->enum('rf_tier', ['low', 'moderate', 'high'])->nullable(); // reserved for ML, added later
            $table->string('model_version')->default('rule-engine-v1');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('risk_scores');
    }
};
