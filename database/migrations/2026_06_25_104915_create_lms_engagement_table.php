<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lms_engagement', function (Blueprint $table) {
            $table->id('lms_id');
            $table->foreignId('student_id')->constrained('students', 'student_id')->cascadeOnDelete();
            $table->date('week_start');
            $table->unsignedInteger('logins')->default(0);
            $table->unsignedInteger('resources_accessed')->default(0);
            $table->unsignedInteger('assignments_submitted')->default(0);
            $table->unsignedInteger('late_submissions')->default(0);
            $table->unsignedInteger('forum_posts')->default(0);
            $table->timestamp('extracted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lms_engagement');
    }
};
