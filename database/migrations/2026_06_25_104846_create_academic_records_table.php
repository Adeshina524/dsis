<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_records', function (Blueprint $table) {
            $table->id('acad_id');
            $table->foreignId('student_id')->constrained('students', 'student_id')->cascadeOnDelete();
            $table->string('semester');
            $table->decimal('gpa_current', 3, 2);
            $table->decimal('gpa_cumulative', 3, 2);
            $table->decimal('attendance_pct', 5, 2);
            $table->unsignedSmallInteger('units_registered');
            $table->unsignedSmallInteger('carryover_count')->default(0);
            $table->boolean('on_probation')->default(false);
            $table->timestamp('extracted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_records');
    }
};
