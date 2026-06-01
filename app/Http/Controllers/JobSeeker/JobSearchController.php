<?php

namespace App\Http\Controllers\JobSeeker;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobMatch;
use App\Models\Notification;
use Illuminate\View\View;
use Illuminate\Http\Request;

class JobSearchController extends Controller
{
    public function index(Request $request): View
    {
        $query = Job::where('status', 'published');

        if ($request->filled('search')) {
            $query->where('title', 'like', "%{$request->search}%")
                  ->orWhere('organization', 'like', "%{$request->search}%");
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', "%{$request->location}%");
        }

        if ($request->filled('job_type')) {
            $query->where('job_type', $request->job_type);
        }

        $jobs = $query->orderBy('published_at', 'desc')->paginate(15);

        // Get user's match scores
        $user = auth()->user();
        $userMatches = JobMatch::where('user_id', $user->id)
            ->pluck('match_score', 'job_id')
            ->toArray();

        return view('jobseeker.jobs.index', [
            'jobs' => $jobs,
            'userMatches' => $userMatches,
        ]);
    }

    public function show(Job $job): View
    {
        $user = auth()->user();
        $match = JobMatch::where('user_id', $user->id)
            ->where('job_id', $job->id)
            ->first();

        return view('jobseeker.jobs.show', [
            'job' => $job,
            'match' => $match,
        ]);
    }

    public function notifications(Request $request): View
    {
        $user = auth()->user();
        $notifications = $user->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('jobseeker.notifications.index', ['notifications' => $notifications]);
    }

    public function markNotificationAsRead(Notification $notification): \Illuminate\Http\JsonResponse
    {
        $this->authorize('view', $notification);
        
        $notification->markAsRead();

        return response()->json(['success' => true]);
    }
}
