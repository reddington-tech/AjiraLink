<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobMatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'job_id',
        'match_score',
        'field_score',
        'education_score',
        'skills_score',
        'email_sent',
        'email_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'match_score' => 'float',
            'field_score' => 'float',
            'education_score' => 'float',
            'skills_score' => 'float',
            'email_sent' => 'boolean',
            'email_sent_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class);
    }

    public function isQualified(): bool
    {
        return $this->match_score >= config('app.match_score_threshold', 70);
    }
}
