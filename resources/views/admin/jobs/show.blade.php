@extends('layouts.app')

@section('title', $job->title)

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <a href="{{ route('admin.jobs.index') }}" class="btn btn-secondary mb-3">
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
                    <p>{{ $job->description }}</p>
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
                            <strong>Application Link:</strong>
                            @if($job->application_link)
                                <p><a href="{{ $job->application_link }}" target="_blank">{{ $job->application_link }}</a></p>
                            @else
                                <p>N/A</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Status</h5>
                    @if($job->status === 'draft')
                        <span class="badge bg-secondary">Draft</span>
                    @elseif($job->status === 'published')
                        <span class="badge bg-success">Published</span>
                    @else
                        <span class="badge bg-danger">Closed</span>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Actions</h5>
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.jobs.edit', $job) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        @if($job->status === 'draft')
                            <form action="{{ route('admin.jobs.publish', $job) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fas fa-check"></i> Publish
                                </button>
                            </form>
                        @elseif($job->status === 'published')
                            <form action="{{ route('admin.jobs.close', $job) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger w-100">
                                    <i class="fas fa-times"></i> Close
                                </button>
                            </form>
                        @endif
                        <form action="{{ route('admin.jobs.destroy', $job) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100" onclick="return confirm('Delete this job?')">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
