@extends('layouts.app')

@section('title', 'Job Seeker Dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="mb-0"><i class="fas fa-tachometer-alt"></i> My Dashboard</h2>
            <small class="text-muted">Welcome back, {{ auth()->user()->name }}!</small>
        </div>
    </div>

    <!-- Profile Completion -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Profile Completion Status</h5>
                    <div class="progress mb-3" style="height: 25px;">
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: {{ $profileSummary['completion_percentage'] }}%;" 
                             aria-valuenow="{{ $profileSummary['completion_percentage'] }}" 
                             aria-valuemin="0" aria-valuemax="100">
                            {{ $profileSummary['completion_percentage'] }}%
                        </div>
                    </div>
                    <p class="mb-0">
                        @if($profileSummary['completion_percentage'] === 100)
                            <i class="fas fa-check-circle" style="color: #2ecc71;"></i> Your profile is complete!
                        @else
                            <a href="{{ route('seeker.profile.show') }}" class="btn btn-primary btn-sm">Complete Your Profile</a>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recommended Jobs -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-star"></i> Recommended Jobs for You
                </div>
                <div class="card-body">
                    @if($recommendedJobs->count() > 0)
                        <div class="row">
                            @foreach($recommendedJobs as $match)
                                <div class="col-md-4 mb-3">
                                    <div class="card h-100 border-left-success">
                                        <div class="card-body">
                                            <h6 class="card-title">{{ $match->job->title }}</h6>
                                            <p class="card-text small text-muted">{{ $match->job->organization }}</p>
                                            <p class="card-text small">
                                                <i class="fas fa-map-marker-alt"></i> {{ $match->job->location }}
                                            </p>
                                            <div class="mb-2">
                                                <span class="badge bg-success">Match: {{ round($match->match_score) }}%</span>
                                            </div>
                                            <a href="{{ route('seeker.jobs.show', $match->job) }}" class="btn btn-primary btn-sm w-100">
                                                View Details
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">No recommended jobs yet. Complete your profile to get personalized job recommendations!</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Notifications -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-bell"></i> Recent Notifications
                </div>
                <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                    @forelse($recentNotifications as $notification)
                        <div class="alert alert-{{ $notification->is_read ? 'light' : 'primary' }} mb-2">
                            <strong>{{ $notification->title }}</strong>
                            <p class="mb-0 small">{{ $notification->message }}</p>
                            <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                        </div>
                    @empty
                        <p class="text-muted">No notifications yet</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Uploaded Documents -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-file-upload"></i> Your Documents
                </div>
                <div class="card-body">
                    @if($profileSummary['documents']->count() > 0)
                        <ul class="list-group">
                            @foreach($profileSummary['documents'] as $document)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fas fa-file-pdf"></i>
                                        {{ $document->getTypeLabel() }}
                                    </div>
                                    <small class="text-muted">{{ $document->created_at->format('M d, Y') }}</small>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">No documents uploaded yet</p>
                    @endif
                    <a href="{{ route('seeker.profile.show') }}" class="btn btn-primary btn-sm mt-3">
                        Upload Documents
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
