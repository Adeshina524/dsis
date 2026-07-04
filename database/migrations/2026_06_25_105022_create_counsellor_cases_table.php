<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('counsellor_cases', function (Blueprint $table) {
            $table->id('case_id');
            $table->foreignId('student_id')->constrained('students', 'student_id')->cascadeOnDelete();
            $table->foreignId('counsellor_id')->constrained('users');
            $table->date('open_date');
            $table->enum('concern_category', ['academic', 'financial', 'mental_health', 'personal_social']);
            $table->unsignedTinyInteger('counsellor_risk_rating'); // 0=none, 1=low, 2=moderate, 3=high
            $table->string('intervention_type')->nullable();
            $table->text('action_plan')->nullable();
            $table->text('outcome')->nullable();
            $table->enum('status', ['open', 'monitoring', 'closed'])->default('open');
            $table->date('close_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('counsellor_cases');
    }
};
