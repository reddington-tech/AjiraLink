<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Education extends Model
{
    use HasFactory;

    protected $table = 'education';

    protected $fillable = [
        'user_id',
        'level',
        'field_of_study',
        'institution',
        'graduation_year',
    ];

    protected function casts(): array
    {
        return [
            'graduation_year' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function levels(): array
    {
        return [
            'certificate' => 'Certificate',
            'diploma' => 'Diploma',
            'higher_diploma' => 'Higher Diploma',
            'degree' => 'Degree',
            'masters' => 'Masters',
            'phd' => 'PhD',
        ];
    }

    public function getLevelLabel(): string
    {
        return self::levels()[$this->level] ?? $this->level;
    }
}
