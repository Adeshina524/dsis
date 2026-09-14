<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'username', 'email', 'password', 'phone', 'role', 'department', 'is_active',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // A user with role=student is linked to one student record
    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    public function assignedStudents(): HasMany
    {
        return $this->hasMany(Student::class, 'assigned_counsellor_id');
    }

    // Cases where this user is the assigned counsellor
    public function counsellorCases(): HasMany
    {
        return $this->hasMany(CounsellorCase::class, 'counsellor_id');
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class, 'counsellor_id');
    }

    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    public function isCounsellor(): bool
    {
        return $this->role === 'counsellor';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}