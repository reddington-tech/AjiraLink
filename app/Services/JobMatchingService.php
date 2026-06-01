<?php

namespace App\Services;

use App\Models\Job;
use App\Models\User;
use App\Models\JobMatch;
use App\Models\Education;
use Illuminate\Support\Collection;

class JobMatchingService
{
    private const FIELD_WEIGHT = 50;
    private const EDUCATION_WEIGHT = 20;
    private const SKILLS_WEIGHT = 30;

    public function matchJobToAllUsers(Job $job): Collection
    {
        $activeUsers = User::where('role', 'job_seeker')
            ->where('status', 'active')
            ->get();

        $matches = collect();

        foreach ($activeUsers as $user) {
            $score = $this->calculateMatchScore($user, $job);
            
            if ($score['total'] > 0) {
                $matches->push([
                    'user_id' => $user->id,
                    'job_id' => $job->id,
                    'match_score' => $score['total'],
                    'field_score' => $score['field'],
                    'education_score' => $score['education'],
                    'skills_score' => $score['skills'],
                ]);
            }
        }

        return $matches;
    }

    public function calculateMatchScore(User $user, Job $job): array
    {
        $fieldScore = $this->calculateFieldScore($user, $job);
        $educationScore = $this->calculateEducationScore($user, $job);
        $skillsScore = $this->calculateSkillsScore($user, $job);

        $totalScore = $fieldScore + $educationScore + $skillsScore;

        return [
            'field' => $fieldScore,
            'education' => $educationScore,
            'skills' => $skillsScore,
            'total' => $totalScore,
        ];
    }

    private function calculateFieldScore(User $user, Job $job): float
    {
        if (!$job->required_field_of_study) {
            return self::FIELD_WEIGHT; // Full score if no specific field required
        }

        $userEducation = $user->education()->first();

        if (!$userEducation) {
            return 0;
        }

        if (strtolower($userEducation->field_of_study) === strtolower($job->required_field_of_study)) {
            return self::FIELD_WEIGHT;
        }

        return 0;
    }

    private function calculateEducationScore(User $user, Job $job): float
    {
        $userEducation = $user->education()->first();

        if (!$userEducation) {
            return 0;
        }

        $educationLevels = [
            'certificate' => 1,
            'diploma' => 2,
            'higher_diploma' => 3,
            'degree' => 4,
            'masters' => 5,
            'phd' => 6,
        ];

        $userLevel = $educationLevels[$userEducation->level] ?? 0;
        $requiredLevel = $educationLevels[$job->minimum_education_level] ?? 0;

        if ($userLevel >= $requiredLevel) {
            return self::EDUCATION_WEIGHT;
        }

        return 0;
    }

    private function calculateSkillsScore(User $user, Job $job): float
    {
        $requiredSkills = $job->skills()
            ->with('skill')
            ->get()
            ->pluck('skill.name')
            ->toArray();

        if (empty($requiredSkills)) {
            return self::SKILLS_WEIGHT; // Full score if no specific skills required
        }

        $userSkills = $user->skills()
            ->with('skill')
            ->get()
            ->pluck('skill.name')
            ->toArray();

        if (empty($userSkills)) {
            return 0;
        }

        $matchedSkills = array_intersect(
            array_map('strtolower', $userSkills),
            array_map('strtolower', $requiredSkills)
        );

        $matchPercentage = count($matchedSkills) / count($requiredSkills);

        return $matchPercentage * self::SKILLS_WEIGHT;
    }

    public function storeMatches(Job $job, Collection $matches): void
    {
        foreach ($matches as $match) {
            JobMatch::updateOrCreate(
                [
                    'user_id' => $match['user_id'],
                    'job_id' => $match['job_id'],
                ],
                [
                    'match_score' => $match['match_score'],
                    'field_score' => $match['field_score'],
                    'education_score' => $match['education_score'],
                    'skills_score' => $match['skills_score'],
                ]
            );
        }
    }

    public function getQualifiedMatches(Job $job): Collection
    {
        $threshold = config('app.match_score_threshold', 70);

        return $job->matches()
            ->where('match_score', '>=', $threshold)
            ->with('user')
            ->get();
    }
}
