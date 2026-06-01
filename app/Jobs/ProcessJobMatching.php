<?php

namespace App\Jobs;

use App\Models\Job;
use App\Services\JobMatchingService;
use App\Services\EmailNotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessJobMatching implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Job $job
    ) {}

    public function handle(JobMatchingService $matchingService, EmailNotificationService $notificationService): void
    {
        // Run matching engine
        $matches = $matchingService->matchJobToAllUsers($this->job);

        // Store results
        $matchingService->storeMatches($this->job, $matches);

        // Get qualified matches
        $qualifiedMatches = $matchingService->getQualifiedMatches($this->job);

        // Send email alerts
        $qualifiedMatches = array_values($qualifiedMatches->toArray());
        $notificationService->sendJobMatchNotifications($this->job, $qualifiedMatches);
    }
}
