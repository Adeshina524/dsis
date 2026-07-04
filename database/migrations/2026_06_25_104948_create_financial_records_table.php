<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_records', function (Blueprint $table) {
            $table->id('fin_id');
            $table->foreignId('student_id')->constrained('students', 'student_id')->cascadeOnDelete();
            $table->string('semester');
            $table->enum('fee_status', ['paid', 'partial', 'outstanding']);
            $table->decimal('outstanding_amount', 10, 2)->default(0);
            $table->boolean('bursary_status')->default(false);
            $table->unsignedSmallInteger('deferral_count')->default(0);
            $table->timestamp('extracted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_records');
    }
};
