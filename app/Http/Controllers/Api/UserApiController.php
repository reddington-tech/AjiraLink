<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class UserApiController extends Controller
{
    public function profile(): JsonResponse
    {
        $user = auth()->user();

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'status' => $user->status,
                'profile' => $user->profile,
            ],
        ]);
    }

    public function analytics(): JsonResponse
    {
        $this->authorize('viewAny', User::class);

        $totalUsers = User::where('role', 'job_seeker')->count();
        $activeUsers = User::where('role', 'job_seeker')->where('status', 'active')->count();
        $suspendedUsers = User::where('role', 'job_seeker')->where('status', 'suspended')->count();

        return response()->json([
            'success' => true,
            'data' => [
                'total_users' => $totalUsers,
                'active_users' => $activeUsers,
                'suspended_users' => $suspendedUsers,
            ],
        ]);
    }
}
