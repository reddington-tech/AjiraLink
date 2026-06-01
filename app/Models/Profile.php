<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'national_id',
        'county',
        'gender',
        'date_of_birth',
        'bio',
        'profile_photo',
        'profile_completion_percentage',
        'is_complete',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function calculateCompletionPercentage(): int
    {
        $fields = [
            'first_name',
            'last_name',
            'county',
            'gender',
            'date_of_birth',
            'bio',
            'profile_photo',
        ];

        $completed = collect($fields)
            ->filter(fn($field) => !is_null($this->$field) && $this->$field !== '')
            ->count();

        return (int)($completed / count($fields) * 100);
    }

    public function updateCompletionPercentage(): void
    {
        $percentage = $this->calculateCompletionPercentage();
        $this->update([
            'profile_completion_percentage' => $percentage,
            'is_complete' => $percentage === 100,
        ]);
    }
}
