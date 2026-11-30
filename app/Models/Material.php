<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Material extends Model
{
    use HasFactory;

    public const TYPES = ['pdf', 'guia', 'certamen', 'apunte', 'video', 'enlace'];

    protected $fillable = [
        'course_id',
        'title',
        'type',
        'file_url',
        'description',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
