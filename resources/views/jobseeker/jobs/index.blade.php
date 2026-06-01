@extends('layouts.app')

@section('title', 'Browse Jobs')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2><i class="fas fa-briefcase"></i> Browse Jobs</h2>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-12">
            <form action="{{ route('seeker.jobs.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Search jobs..." value="{{ request('search') }}">
                <input type="text" name="location" class="form-control" placeholder="Location..." value="{{ request('location') }}" style="max-width: 150px;">
                <select name="job_type" class="form-select" style="max-width: 150px;">
                    <option value="">All Types</option>
                    @foreach(\App\Models\Job::jobTypes() as $value => $label)
                        <option value="{{ $value }}" {{ request('job_type') === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
        </div>
    </div>

    <div class="row">
        @forelse($jobs as $job)
            <div class="col-md-12 mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h5 class="card-title">{{ $job->title }}</h5>
                                <p class="text-muted">{{ $job->organization }}</p>
                                <p class="card-text small">
                                    <i class="fas fa-map-marker-alt"></i> {{ $job->location }} |
                                    <i class="fas fa-briefcase"></i> {{ $job->getJobTypeLabel() }} |
                                    <i class="fas fa-calendar"></i> Deadline: {{ $job->application_deadline->format('M d, Y') }}
                                </p>
                                <p class="card-text">{{ Str::limit($job->description, 150) }}</p>
                            </div>
                            <div class="col-md-4 text-end">
                                @if(isset($userMatches[$job->id]))
                                    <div class="mb-3">
                                        <strong>Your Match Score:</strong>
                                        <p style="font-size: 2rem; color: #2ecc71; margin: 0;">
                                            {{ round($userMatches[$job->id]) }}%
                                        </p>
                                        @if($userMatches[$job->id] >= 70)
                                            <span class="badge bg-success">Good Match</span>
                                        @elseif($userMatches[$job->id] >= 50)
                                            <span class="badge bg-warning">Fair Match</span>
                                        @else
                                            <span class="badge bg-danger">Low Match</span>
                                        @endif
                                    </div>
                                @endif
                                <a href="{{ route('seeker.jobs.show', $job) }}" class="btn btn-primary btn-sm">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-md-12">
                <div class="alert alert-info" role="alert">
                    <i class="fas fa-info-circle"></i> No jobs found matching your criteria.
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $jobs->links() }}
    </div>
</div>
@endsection
