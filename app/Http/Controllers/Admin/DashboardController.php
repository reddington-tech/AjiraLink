<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Job;
use App\Models\JobMatch;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalUsers = User::where('role', 'job_seeker')->count();
        $totalJobs = Job::where('status', 'published')->count();
        $totalMatches = JobMatch::count();
        $emailsSent = JobMatch::where('email_sent', true)->count();
        $recentRegistrations = User::where('role', 'job_seeker')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'totalUsers' => $totalUsers,
            'totalJobs' => $totalJobs,
            'totalMatches' => $totalMatches,
            'emailsSent' => $emailsSent,
            'recentRegistrations' => $recentRegistrations,
        ]);
    }
}
