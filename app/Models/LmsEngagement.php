<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LmsEngagement extends Model
{
    protected $table = 'lms_engagement';

    protected $primaryKey = 'lms_id';

    protected $fillable = [
        'student_id', 'week_start', 'logins', 'resources_accessed',
        'assignments_submitted', 'late_submissions', 'forum_posts', 'extracted_at',
    ];

    protected function casts(): array
    {
        return [
            'week_start' => 'date',
            'extracted_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }
}
