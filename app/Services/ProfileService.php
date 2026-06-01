<?php

namespace App\Services;

use App\Models\User;
use App\Models\Profile;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Document;

class ProfileService
{
    public function calculateProfileCompletion(User $user): int
    {
        $profile = $user->profile;
        $checklist = [
            'personal' => $this->checkPersonalInfo($profile),
            'education' => !$user->education()->doesntExist(),
            'skills' => !$user->skills()->doesntExist(),
            'experience' => !$user->experience()->doesntExist(),
            'documents' => !$user->documents()->doesntExist(),
        ];

        $completed = array_filter($checklist);
        $percentage = (count($completed) / count($checklist)) * 100;

        return (int)$percentage;
    }

    private function checkPersonalInfo(Profile $profile): bool
    {
        return !is_null($profile->first_name) &&
               !is_null($profile->last_name) &&
               !is_null($profile->county) &&
               !is_null($profile->gender) &&
               !is_null($profile->date_of_birth) &&
               !is_null($profile->profile_photo);
    }

    public function updateProfileCompletion(User $user): void
    {
        $percentage = $this->calculateProfileCompletion($user);
        
        $user->profile()->update([
            'profile_completion_percentage' => $percentage,
            'is_complete' => $percentage === 100,
        ]);
    }

    public function getProfileSummary(User $user): array
    {
        $profile = $user->profile;
        $education = $user->education()->first();
        $experience = $user->experience()->get();
        $documents = $user->documents()->get();

        return [
            'profile' => $profile,
            'education' => $education,
            'experience' => $experience,
            'documents' => $documents,
            'completion_percentage' => $profile->profile_completion_percentage ?? 0,
            'is_complete' => $profile->is_complete ?? false,
        ];
    }
}
