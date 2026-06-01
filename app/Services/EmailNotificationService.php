<?php

namespace App\Services;

use App\Models\Job;
use App\Models\User;
use App\Models\Notification;
use App\Mail\JobMatchNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;

class EmailNotificationService
{
    public function sendJobMatchNotifications(Job $job, array $qualifiedMatches): void
    {
        foreach ($qualifiedMatches as $match) {
            $user = $match->user;

            // Send email
            Mail::queue(new JobMatchNotification($user, $job, $match));

            // Create in-system notification
            $this->createSystemNotification($user, $job, $match);

            // Mark email as sent
            $match->update([
                'email_sent' => true,
                'email_sent_at' => now(),
            ]);
        }
    }

    private function createSystemNotification(User $user, Job $job, $match): void
    {
        Notification::create([
            'user_id' => $user->id,
            'job_id' => $job->id,
            'title' => "New Job Opportunity: {$job->title}",
            'message' => "A new job opportunity matching your qualifications has been posted. Match Score: {$match->match_score}%",
            'type' => 'job_match',
        ]);
    }

    public function sendNotificationToUser(User $user, string $title, string $message, string $type = 'system', Job $job = null): void
    {
        Notification::create([
            'user_id' => $user->id,
            'job_id' => $job?->id,
            'title' => $title,
            'message' => $message,
            'type' => $type,
        ]);
    }
}
