<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\Skill;
use App\Jobs\ProcessJobMatching;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class JobManagementController extends Controller
{
    public function __construct(private ActivityLogService $activityLogService) {}

    public function index(Request $request): View
    {
        $query = Job::query();

        if ($request->filled('search')) {
            $query->where('title', 'like', "%{$request->search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $jobs = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.jobs.index', ['jobs' => $jobs]);
    }

    public function create(): View
    {
        $skills = Skill::all();
        $educationLevels = Job::educationLevels();
        $jobTypes = Job::jobTypes();

        return view('admin.jobs.create', [
            'skills' => $skills,
            'educationLevels' => $educationLevels,
            'jobTypes' => $jobTypes,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'organization' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'job_category' => 'required|string|max:255',
            'job_type' => 'required|in:full_time,part_time,contract,temporary,internship',
            'description' => 'required|string',
            'minimum_education_level' => 'required|in:certificate,diploma,higher_diploma,degree,masters,phd',
            'required_field_of_study' => 'nullable|string|max:255',
            'years_of_experience_required' => 'required|integer|min:0',
            'application_deadline' => 'required|date|after:today',
            'application_link' => 'nullable|url',
            'skills' => 'nullable|array',
        ]);

        $job = Job::create([
            ...$validated,
            'created_by' => auth()->id(),
            'status' => 'draft',
        ]);

        if ($request->filled('skills')) {
            $job->skills()->sync($request->skills);
        }

        $this->activityLogService->log('job_created', 'Job', $job->id);

        return redirect()->route('admin.jobs.show', $job)->with('success', 'Job created successfully');
    }

    public function show(Job $job): View
    {
        $skills = Skill::all();
        $jobSkills = $job->skills()->pluck('skill_id')->toArray();

        return view('admin.jobs.show', [
            'job' => $job,
            'skills' => $skills,
            'jobSkills' => $jobSkills,
        ]);
    }

    public function edit(Job $job): View
    {
        $skills = Skill::all();
        $jobSkills = $job->skills()->pluck('skill_id')->toArray();
        $educationLevels = Job::educationLevels();
        $jobTypes = Job::jobTypes();

        return view('admin.jobs.edit', [
            'job' => $job,
            'skills' => $skills,
            'jobSkills' => $jobSkills,
            'educationLevels' => $educationLevels,
            'jobTypes' => $jobTypes,
        ]);
    }

    public function update(Request $request, Job $job): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'organization' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'job_category' => 'required|string|max:255',
            'job_type' => 'required|in:full_time,part_time,contract,temporary,internship',
            'description' => 'required|string',
            'minimum_education_level' => 'required|in:certificate,diploma,higher_diploma,degree,masters,phd',
            'required_field_of_study' => 'nullable|string|max:255',
            'years_of_experience_required' => 'required|integer|min:0',
            'application_deadline' => 'required|date|after:today',
            'application_link' => 'nullable|url',
            'skills' => 'nullable|array',
        ]);

        $job->update($validated);

        if ($request->filled('skills')) {
            $job->skills()->sync($request->skills);
        }

        $this->activityLogService->log('job_updated', 'Job', $job->id);

        return redirect()->route('admin.jobs.show', $job)->with('success', 'Job updated successfully');
    }

    public function publish(Job $job): RedirectResponse
    {
        $job->publish();

        // Dispatch matching job
        ProcessJobMatching::dispatch($job);

        $this->activityLogService->log('job_published', 'Job', $job->id);

        return redirect()->back()->with('success', 'Job published successfully and matching in progress');
    }

    public function close(Job $job): RedirectResponse
    {
        $job->close();
        
        $this->activityLogService->log('job_closed', 'Job', $job->id);

        return redirect()->back()->with('success', 'Job closed successfully');
    }

    public function destroy(Job $job): RedirectResponse
    {
        $this->activityLogService->log('job_deleted', 'Job', $job->id);
        
        $job->delete();

        return redirect()->route('admin.jobs.index')->with('success', 'Job deleted successfully');
    }
}
