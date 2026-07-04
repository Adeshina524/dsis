<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wellbeing_records', function (Blueprint $table) {
            $table->id('record_id');
            $table->foreignId('student_id')->constrained('students', 'student_id')->cascadeOnDelete();
            $table->date('survey_date');
            $table->decimal('academic_score', 4, 2);
            $table->decimal('psychological_score', 4, 2);
            $table->decimal('financial_score', 4, 2);
            $table->decimal('social_score', 4, 2);
            $table->decimal('physical_score', 4, 2);
            $table->decimal('composite_score', 4, 2);
            $table->json('raw_responses')->nullable(); // the 28 individual answers
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wellbeing_records');
    }
};
