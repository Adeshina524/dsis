<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiskScore extends Model
{
    protected $primaryKey = 'score_id';

    protected $fillable = [
        'student_id', 'score_date', 'risk_value', 'risk_tier', 'rule_tier', 'rf_tier', 'model_version', 'triggered_rules',
    ];

    protected function casts(): array
    {
        return [
            'score_date' => 'date',
            'triggered_rules' => 'array',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }

    public function isFlagged(): bool
    {
        return in_array($this->risk_tier, ['moderate', 'high']);
    }
    
}