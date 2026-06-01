<?php

namespace App\Http\Controllers\JobSeeker;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobMatch;
use App\Services\ProfileService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private ProfileService $profileService) {}

    public function index(): View
    {
        $user = auth()->user();
        $profileSummary = $this->profileService->getProfileSummary($user);

        $recommendedJobs = JobMatch::where('user_id', $user->id)
            ->where('match_score', '>=', config('app.match_score_threshold', 70))
            ->orderBy('match_score', 'desc')
            ->with('job')
            ->limit(6)
            ->get();

        $recentNotifications = $user->notifications()
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('jobseeker.dashboard', [
            'profileSummary' => $profileSummary,
            'recommendedJobs' => $recommendedJobs,
            'recentNotifications' => $recentNotifications,
        ]);
    }
}
