<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Job extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'organization',
        'location',
        'job_category',
        'job_type',
        'description',
        'minimum_education_level',
        'required_field_of_study',
        'years_of_experience_required',
        'application_deadline',
        'application_link',
        'status',
        'created_by',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'application_deadline' => 'date',
            'published_at' => 'datetime',
            'years_of_experience_required' => 'integer',
        ];
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function skills(): HasMany
    {
        return $this->hasMany(JobSkill::class);
    }

    public function matches(): HasMany
    {
        return $this->hasMany(JobMatch::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function publish(): void
    {
        $this->update([
            'status' => 'published',
            'published_at' => now(),
        ]);
    }

    public function close(): void
    {
        $this->update(['status' => 'closed']);
    }

    public static function jobTypes(): array
    {
        return [
            'full_time' => 'Full Time',
            'part_time' => 'Part Time',
            'contract' => 'Contract',
            'temporary' => 'Temporary',
            'internship' => 'Internship',
        ];
    }

    public static function educationLevels(): array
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

    public function getJobTypeLabel(): string
    {
        return self::jobTypes()[$this->job_type] ?? $this->job_type;
    }

    public function getEducationLevelLabel(): string
    {
        return self::educationLevels()[$this->minimum_education_level] ?? $this->minimum_education_level;
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->slug) {
                $model->slug = Str::slug($model->title . '-' . time());
            }
        });
    }
}
