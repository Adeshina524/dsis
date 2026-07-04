<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alert extends Model
{
    protected $primaryKey = 'alert_id';

    protected $fillable = [
        'student_id', 'counsellor_id', 'generated_at', 'risk_tier',
        'sms_status', 'email_status', 'acknowledged_at',
    ];

    protected function casts(): array
    {
        return [
            'generated_at' => 'datetime',
            'acknowledged_at' => 'datetime',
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
}
