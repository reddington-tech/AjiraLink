<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function types(): array
    {
        return [
            'cv' => 'Curriculum Vitae',
            'academic_certificate' => 'Academic Certificate',
            'professional_certificate' => 'Professional Certificate',
        ];
    }

    public function getTypeLabel(): string
    {
        return self::types()[$this->type] ?? $this->type;
    }
}
