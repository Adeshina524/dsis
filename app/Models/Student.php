<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $primaryKey = 'student_id';

    protected $fillable = [
        'user_id', 'matric_no', 'firstname', 'lastname', 'gender', 'accommodation_type', 'department', 'level', 'enrolment_date', 'assigned_counsellor_id',
    ];

    protected function casts(): array
    {
        return [
            'enrolment_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function wellbeingRecords(): HasMany
    {
        return $this->hasMany(WellbeingRecord::class, 'student_id', 'student_id');
    }

    public function riskScores(): HasMany
    {
        return $this->hasMany(RiskScore::class, 'student_id', 'student_id');
    }

    public function academicRecords(): HasMany
    {
        return $this->hasMany(AcademicRecord::class, 'student_id', 'student_id');
    }

    public function lmsEngagement(): HasMany
    {
        return $this->hasMany(LmsEngagement::class, 'student_id', 'student_id');
    }

    public function financialRecords(): HasMany
    {
        return $this->hasMany(FinancialRecord::class, 'student_id', 'student_id');
    }

    public function counsellorCases(): HasMany
    {
        return $this->hasMany(CounsellorCase::class, 'student_id', 'student_id');
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class, 'student_id', 'student_id');
    }

    public function fullName(): string
    {
        return "{$this->firstname} {$this->lastname}";
    }

    public function assignedCounsellor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_counsellor_id');
    }
}
