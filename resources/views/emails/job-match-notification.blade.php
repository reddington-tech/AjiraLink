<div style="background-color: #f5f5f5; padding: 20px; font-family: Arial, sans-serif;">
    <div style="max-width: 600px; margin: 0 auto; background-color: white; padding: 30px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <div style="border-bottom: 3px solid #2ecc71; padding-bottom: 20px; margin-bottom: 20px;">
            <h1 style="color: #2ecc71; margin: 0;">AjiraLink</h1>
            <p style="color: #999; margin: 5px 0 0 0;">Connecting Skills to Opportunities</p>
        </div>

        <h2 style="color: #333;">Hello {{ $user->name }},</h2>

        <p style="color: #555; line-height: 1.6;">
            A new job opportunity has been posted that matches your qualifications!
        </p>

        <div style="background-color: #f9f9f9; padding: 20px; border-left: 4px solid #2ecc71; margin: 20px 0;">
            <h3 style="color: #333; margin-top: 0;">{{ $job->title }}</h3>
            <p style="color: #666; margin: 5px 0;"><strong>Organization:</strong> {{ $job->organization }}</p>
            <p style="color: #666; margin: 5px 0;"><strong>Location:</strong> {{ $job->location }}</p>
            <p style="color: #666; margin: 5px 0;"><strong>Job Type:</strong> {{ $job->getJobTypeLabel() }}</p>
            <p style="color: #666; margin: 5px 0;"><strong>Application Deadline:</strong> {{ $job->application_deadline->format('F d, Y') }}</p>
        </div>

        <div style="background-color: #e8f8f5; padding: 20px; border-radius: 5px; text-align: center; margin: 20px 0;">
            <p style="color: #333; margin: 0;">Your Match Score</p>
            <p style="color: #2ecc71; font-size: 2.5rem; font-weight: bold; margin: 10px 0;">{{ round($match->match_score) }}%</p>
            <p style="color: #666; margin: 0;">You are a great match for this position!</p>
        </div>

        <p style="color: #555; line-height: 1.6;">
            <strong>Match Breakdown:</strong>
        </p>
        <ul style="color: #666; line-height: 1.8;">
            <li>Field of Study Match: {{ $match->field_score }}/50 points</li>
            <li>Education Level Match: {{ $match->education_score }}/20 points</li>
            <li>Skills Match: {{ $match->skills_score }}/30 points</li>
        </ul>

        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ url(route('seeker.jobs.show', $job)) }}" style="background-color: #2ecc71; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block; font-weight: bold;">
                View Job Details
            </a>
        </div>

        <p style="color: #555; line-height: 1.6;">
            Login to AjiraLink to view the full details and apply for this position if you're interested.
        </p>

        <hr style="border: none; border-top: 1px solid #eee; margin: 30px 0;">

        <p style="color: #999; font-size: 12px;">
            This is an automated email. Please do not reply to this message. If you have any questions, please contact our support team.
        </p>

        <p style="color: #2ecc71; text-align: center; margin: 20px 0 0 0;">
            AjiraLink Team<br>
            Connecting Skills to Opportunities
        </p>
    </div>
</div>
