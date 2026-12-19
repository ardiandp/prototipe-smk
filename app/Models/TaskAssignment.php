<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['work_order_id', 'student_id', 'teacher_id', 'material_id', 'task_name', 'status', 'output_quantity'])]
class TaskAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'work_order_id',
        'student_id',
        'teacher_id',
        'material_id',
        'task_name',
        'status',
        'output_quantity',
    ];

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class)->nullable();
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class)->nullable();
    }
}