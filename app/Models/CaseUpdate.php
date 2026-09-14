<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaseUpdate extends Model
{
    protected $primaryKey = 'update_id';

    protected $fillable = ['case_id', 'updated_by', 'status', 'notes'];

    public function case(): BelongsTo
    {
        return $this->belongsTo(CounsellorCase::class, 'case_id', 'case_id');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}