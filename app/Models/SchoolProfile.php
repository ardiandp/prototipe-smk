<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolProfile extends Model
{
    use HasFactory;

    #[Fillable(['name', 'npsn', 'address', 'phone', 'email', 'logo_path'])]
    protected $fillable = ['name', 'npsn', 'address', 'phone', 'email', 'logo_path'];

    /** Return the single school profile, creating a placeholder when empty. */
    public static function current(): self
    {
        return static::query()->firstOrCreate([], ['name' => 'SMK Contoh']);
    }
}
