<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademicRecord extends Model
{
    protected $primaryKey = 'acad_id';

    protected $fillable = [
        'student_id', 'semester', 'gpa_current', 'gpa_cumulative', 'attendance_pct',
        'units_registered', 'carryover_count', 'on_probation', 'extracted_at',
    ];

    protected function casts(): array
    {
        return [
            'on_probation' => 'boolean',
            'extracted_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }
}