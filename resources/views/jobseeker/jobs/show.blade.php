@extends('layouts.app')

@section('title', $job->title)

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <a href="{{ route('seeker.jobs.index') }}" class="btn btn-secondary mb-3">
                <i class="fas fa-arrow-left"></i> Back
            </a>
            <h2>{{ $job->title }}</h2>
            <small class="text-muted">{{ $job->organization }}</small>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Job Details</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>Location:</strong>
                            <p>{{ $job->location }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Job Type:</strong>
                            <p>{{ $job->getJobTypeLabel() }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Category:</strong>
                            <p>{{ $job->job_category }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Experience Required:</strong>
                            <p>{{ $job->years_of_experience_required }} years</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Education Level:</strong>
                            <p>{{ $job->getEducationLevelLabel() }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Field of Study:</strong>
                            <p>{{ $job->required_field_of_study ?? 'Any' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Description</h5>
                    <p>{!! nl2br($job->description) !!}</p>
                </div>
            </div>

            @if($job->skills->count() > 0)
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Required Skills</h5>
                        @foreach($job->skills as $skill)
                            <span class="badge bg-info">{{ $skill->skill->name }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Application Information</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>Deadline:</strong>
                            <p>{{ $job->application_deadline->format('M d, Y') }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Posted:</strong>
                            <p>{{ $job->published_at ? $job->published_at->diffForHumans() : 'N/A' }}</p>
                        </div>
                    </div>
                    @if($job->application_link)
                        <a href="{{ $job->application_link }}" target="_blank" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-external-link-alt"></i> Apply Now
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            @if($match)
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <h5 class="card-title">Your Match Score</h5>
                        <div style="font-size: 3rem; color: #2ecc71; font-weight: bold; margin: 20px 0;">
                            {{ round($match->match_score) }}%
                        </div>
                        @if($match->match_score >= 70)
                            <span class="badge bg-success" style="font-size: 1rem;">Excellent Match</span>
                        @elseif($match->match_score >= 50)
                            <span class="badge bg-warning" style="font-size: 1rem;">Good Match</span>
                        @else
                            <span class="badge bg-danger" style="font-size: 1rem;">Low Match</span>
                        @endif

                        <div class="mt-4 text-start">
                            <div class="mb-3">
                                <strong>Field of Study Score:</strong>
                                <div class="progress">
                                    <div class="progress-bar bg-success" style="width: {{ ($match->field_score / 50) * 100 }}%"></div>
                                </div>
                                <small class="text-muted">{{ $match->field_score }} / 50</small>
                            </div>
                            <div class="mb-3">
                                <strong>Education Score:</strong>
                                <div class="progress">
                                    <div class="progress-bar bg-info" style="width: {{ ($match->education_score / 20) * 100 }}%"></div>
                                </div>
                                <small class="text-muted">{{ $match->education_score }} / 20</small>
                            </div>
                            <div class="mb-3">
                                <strong>Skills Score:</strong>
                                <div class="progress">
                                    <div class="progress-bar bg-warning" style="width: {{ ($match->skills_score / 30) * 100 }}%"></div>
                                </div>
                                <small class="text-muted">{{ $match->skills_score }} / 30</small>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Company Info</h5>
                    <p><strong>Organization:</strong> {{ $job->organization }}</p>
                    <p class="mb-0"><strong>Location:</strong> {{ $job->location }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
