<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Guardian extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUSES = ['active', 'inactive'];

    #[Fillable(['user_id', 'full_name', 'phone', 'email', 'address', 'status'])]
    protected $fillable = ['user_id', 'full_name', 'phone', 'email', 'address', 'status'];

    /** Get the user account linked to the guardian. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Get the students linked to the guardian. */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'student_guardians')
            ->using(StudentGuardian::class)
            ->withPivot(['relationship', 'is_primary'])
            ->withTimestamps();
    }

    /** Limit the query to active guardians. */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}