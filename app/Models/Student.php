<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUSES = ['active', 'graduated', 'transferred', 'inactive'];

    #[Fillable([
        'user_id',
        'nis',
        'nisn',
        'full_name',
        'gender',
        'birth_place',
        'birth_date',
        'address',
        'phone',
        'admission_year',
        'status',
    ])]
    protected $fillable = [
        'user_id',
        'nis',
        'nisn',
        'full_name',
        'gender',
        'birth_place',
        'birth_date',
        'address',
        'phone',
        'admission_year',
        'status',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'admission_year' => 'integer',
    ];

    /** Get the user account linked to the student. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Get the guardians linked to the student. */
    public function guardians(): BelongsToMany
    {
        return $this->belongsToMany(Guardian::class, 'student_guardians')
            ->using(StudentGuardian::class)
            ->withPivot(['relationship', 'is_primary'])
            ->withTimestamps();
    }

    /** Get the primary guardian relation, if any. */
    public function primaryGuardian(): ?Guardian
    {
        return $this->guardians->firstWhere('pivot.is_primary', true);
    }

    /** Get the class enrollment records for this student. */
    public function enrollments(): HasMany
    {
        return $this->hasMany(ClassEnrollment::class);
    }

    /** Get the lesson attendance rows for this student. */
    public function attendances(): HasMany
    {
        return $this->hasMany(StudentAttendance::class);
    }

    /** Limit the query to active students. */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
