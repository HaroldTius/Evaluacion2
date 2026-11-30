<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    use HasFactory;

    public const STATUSES = ['activa', 'completada', 'cancelada'];

    protected $fillable = [
        'user_id',
        'course_id',
        'status',
        'price_paid',
        'enrolled_at',
    ];

    protected function casts(): array
    {
        return [
            'price_paid' => 'decimal:2',
            'enrolled_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Enrollment $enrollment) {
            $enrollment->price_paid = $enrollment->course->price;
            $enrollment->status ??= 'activa';
            $enrollment->enrolled_at ??= now();
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
