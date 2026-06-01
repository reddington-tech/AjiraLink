<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class UserManagementController extends Controller
{
    public function __construct(private ActivityLogService $activityLogService) {}

    public function index(Request $request): View
    {
        $query = User::where('role', 'job_seeker');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->paginate(15);

        return view('admin.users.index', ['users' => $users]);
    }

    public function show(User $user): View
    {
        return view('admin.users.show', ['user' => $user]);
    }

    public function suspend(User $user): RedirectResponse
    {
        $user->update(['status' => 'suspended']);
        
        $this->activityLogService->log(
            'user_suspended',
            'User',
            $user->id
        );

        return redirect()->back()->with('success', 'User suspended successfully');
    }

    public function activate(User $user): RedirectResponse
    {
        $user->update(['status' => 'active']);
        
        $this->activityLogService->log(
            'user_activated',
            'User',
            $user->id
        );

        return redirect()->back()->with('success', 'User activated successfully');
    }
}
