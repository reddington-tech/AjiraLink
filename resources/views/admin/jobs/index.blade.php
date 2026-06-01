@extends('layouts.app')

@section('title', 'Manage Jobs')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2><i class="fas fa-briefcase"></i> Job Management</h2>
        </div>
        <div class="col-md-6">
            <a href="{{ route('admin.jobs.create') }}" class="btn btn-success float-end">
                <i class="fas fa-plus"></i> Create New Job
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-12">
            <form action="{{ route('admin.jobs.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Search jobs..." value="{{ request('search') }}">
                <select name="status" class="form-select" style="max-width: 150px;">
                    <option value="">All Status</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Job Title</th>
                        <th>Organization</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Deadline</th>
                        <th>Posted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jobs as $job)
                        <tr>
                            <td>
                                <strong>{{ $job->title }}</strong>
                            </td>
                            <td>{{ $job->organization }}</td>
                            <td>{{ $job->location }}</td>
                            <td>
                                @if($job->status === 'draft')
                                    <span class="badge bg-secondary">Draft</span>
                                @elseif($job->status === 'published')
                                    <span class="badge bg-success">Published</span>
                                @else
                                    <span class="badge bg-danger">Closed</span>
                                @endif
                            </td>
                            <td>{{ $job->application_deadline->format('M d, Y') }}</td>
                            <td>{{ $job->created_at->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('admin.jobs.show', $job) }}" class="btn btn-sm btn-info">View</a>
                                <a href="{{ route('admin.jobs.edit', $job) }}" class="btn btn-sm btn-warning">Edit</a>
                                @if($job->status === 'draft')
                                    <form action="{{ route('admin.jobs.publish', $job) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">Publish</button>
                                    </form>
                                @elseif($job->status === 'published')
                                    <form action="{{ route('admin.jobs.close', $job) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger">Close</button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.jobs.destroy', $job) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this job?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No jobs found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $jobs->links() }}
    </div>
</div>
@endsection
