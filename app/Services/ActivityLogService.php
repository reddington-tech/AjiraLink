<?php

namespace App\Services;

use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Request;

class ActivityLogService
{
    public function log(string $action, string $model, int $modelId = null, array $changes = null, User $user = null): void
    {
        $user = $user ?? auth()->user();

        ActivityLog::create([
            'user_id' => $user?->id,
            'action' => $action,
            'model' => $model,
            'model_id' => $modelId,
            'changes' => $changes,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }

    public function getUserActivityLogs(User $user, int $limit = 50)
    {
        return $user->activityLogs()
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
