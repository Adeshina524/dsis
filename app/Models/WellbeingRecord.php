<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WellbeingRecord extends Model
{
    protected $primaryKey = 'record_id';

    protected $fillable = [
        'student_id', 'survey_date', 'academic_score', 'psychological_score',
        'financial_score', 'social_score', 'physical_score', 'composite_score', 'raw_responses','agitation_score',
    ];

    protected function casts(): array
    {
        return [
            'survey_date' => 'date',
            'raw_responses' => 'array',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }
}