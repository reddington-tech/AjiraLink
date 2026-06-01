<?php

namespace App\Mail;

use App\Models\User;
use App\Models\Job;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class JobMatchNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public Job $job,
        public $match
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Job Opportunity Matching Your Qualifications',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.job-match-notification',
        );
    }
}
