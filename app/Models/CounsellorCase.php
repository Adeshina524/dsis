<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CounsellorCase extends Model
{
    protected $table = 'counsellor_cases';

    protected $primaryKey = 'case_id';

    protected $fillable = [
        'student_id', 'counsellor_id', 'open_date', 'concern_category',
        'counsellor_risk_rating', 'intervention_type', 'action_plan',
        'outcome', 'status', 'close_date',
    ];

    protected function casts(): array
    {
        return [
            'open_date' => 'date',
            'close_date' => 'date',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }

    public function counsellor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'counsellor_id');
    }

    public function updates(): HasMany
    {
        return $this->hasMany(CaseUpdate::class, 'case_id', 'case_id')->latest('update_id');
    }
}
