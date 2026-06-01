<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobMatch;
use App\Services\JobMatchingService;
use Illuminate\Http\JsonResponse;

class JobMatchingApiController extends Controller
{
    public function __construct(private JobMatchingService $matchingService) {}

    public function calculateMatch(Job $job): JsonResponse
    {
        $this->authorize('update', $job);

        $user = auth()->user();
        $score = $this->matchingService->calculateMatchScore($user, $job);

        return response()->json([
            'success' => true,
            'data' => [
                'user_id' => $user->id,
                'job_id' => $job->id,
                'match_score' => $score['total'],
                'field_score' => $score['field'],
                'education_score' => $score['education'],
                'skills_score' => $score['skills'],
                'is_qualified' => $score['total'] >= config('app.match_score_threshold', 70),
            ],
        ]);
    }

    public function jobMatches(Job $job): JsonResponse
    {
        $this->authorize('update', $job);

        $matches = $job->matches()
            ->with('user')
            ->orderBy('match_score', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $matches,
        ]);
    }

    public function userMatches(): JsonResponse
    {
        $user = auth()->user();
        $matches = $user->jobMatches()
            ->with('job')
            ->orderBy('match_score', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $matches,
        ]);
    }

    public function qualifiedMatches(Job $job): JsonResponse
    {
        $this->authorize('update', $job);

        $qualifiedMatches = $this->matchingService->getQualifiedMatches($job);

        return response()->json([
            'success' => true,
            'count' => $qualifiedMatches->count(),
            'data' => $qualifiedMatches->toArray(),
        ]);
    }
}
