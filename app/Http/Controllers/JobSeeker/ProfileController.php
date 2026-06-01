<?php

namespace App\Http\Controllers\JobSeeker;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Profile;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Document;
use App\Models\Skill;
use App\Services\ProfileService;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function __construct(
        private ProfileService $profileService,
        private ActivityLogService $activityLogService
    ) {}

    public function show(): View
    {
        $user = auth()->user();
        $profileSummary = $this->profileService->getProfileSummary($user);
        $allSkills = Skill::all();
        $userSkillIds = $user->skills()->pluck('skill_id')->toArray();

        return view('jobseeker.profile.show', [
            'profileSummary' => $profileSummary,
            'allSkills' => $allSkills,
            'userSkillIds' => $userSkillIds,
        ]);
    }

    public function updatePersonalInfo(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $profile = $user->profile ?? new Profile(['user_id' => $user->id]);

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'national_id' => 'nullable|string|max:50|unique:profiles,national_id,' . $profile->id,
            'county' => 'required|string|max:255',
            'gender' => 'required|in:male,female,other',
            'date_of_birth' => 'required|date',
            'bio' => 'nullable|string|max:1000',
        ]);

        $profile->fill($validated);
        $profile->user_id = $user->id;
        $profile->save();

        if ($request->hasFile('profile_photo')) {
            // Delete old photo if exists
            if ($profile->profile_photo && Storage::exists($profile->profile_photo)) {
                Storage::delete($profile->profile_photo);
            }

            $path = $request->file('profile_photo')->store('profiles', 'public');
            $profile->update(['profile_photo' => $path]);
        }

        $this->profileService->updateProfileCompletion($user);
        $this->activityLogService->log('profile_updated', 'Profile', $profile->id);

        return redirect()->back()->with('success', 'Personal information updated successfully');
    }

    public function addEducation(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $validated = $request->validate([
            'level' => 'required|in:certificate,diploma,higher_diploma,degree,masters,phd',
            'field_of_study' => 'required|string|max:255',
            'institution' => 'required|string|max:255',
            'graduation_year' => 'required|integer|min:1950|max:' . now()->year,
        ]);

        $education = $user->education()->create($validated);
        
        $this->profileService->updateProfileCompletion($user);
        $this->activityLogService->log('education_added', 'Education', $education->id);

        return redirect()->back()->with('success', 'Education added successfully');
    }

    public function addExperience(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $validated = $request->validate([
            'job_title' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'years_of_experience' => 'required|integer|min:0|max:100',
        ]);

        $experience = $user->experience()->create($validated);
        
        $this->profileService->updateProfileCompletion($user);
        $this->activityLogService->log('experience_added', 'Experience', $experience->id);

        return redirect()->back()->with('success', 'Experience added successfully');
    }

    public function addSkills(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $validated = $request->validate([
            'skills' => 'required|array|min:1',
            'skills.*' => 'required|integer|exists:skills,id',
        ]);

        $user->skills()->sync($validated['skills']);
        
        $this->profileService->updateProfileCompletion($user);
        $this->activityLogService->log('skills_updated', 'User', $user->id);

        return redirect()->back()->with('success', 'Skills updated successfully');
    }

    public function uploadDocument(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $validated = $request->validate([
            'type' => 'required|in:cv,academic_certificate,professional_certificate',
            'file' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        // Delete old document of same type if exists
        $user->documents()->where('type', $validated['type'])->delete();

        $file = $request->file('file');
        $path = $file->store('documents', 'public');

        $document = $user->documents()->create([
            'type' => $validated['type'],
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ]);

        $this->profileService->updateProfileCompletion($user);
        $this->activityLogService->log('document_uploaded', 'Document', $document->id);

        return redirect()->back()->with('success', 'Document uploaded successfully');
    }
}
