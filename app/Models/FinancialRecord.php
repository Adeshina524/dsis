<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancialRecord extends Model
{
    protected $primaryKey = 'fin_id';

    protected $fillable = [
        'student_id', 'semester', 'fee_status', 'outstanding_amount',
        'bursary_status', 'deferral_count', 'extracted_at',
    ];

    protected function casts(): array
    {
        return [
            'bursary_status' => 'boolean',
            'extracted_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }
}