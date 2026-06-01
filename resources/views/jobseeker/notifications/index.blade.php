@extends('layouts.app')

@section('title', 'My Notifications')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2><i class="fas fa-bell"></i> My Notifications</h2>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            @forelse($notifications as $notification)
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-10">
                                <h5 class="card-title @if(!$notification->is_read) fw-bold @endif">
                                    {{ $notification->title }}
                                    @if(!$notification->is_read)
                                        <span class="badge bg-primary">New</span>
                                    @endif
                                </h5>
                                <p class="card-text">{{ $notification->message }}</p>
                                <small class="text-muted">
                                    <i class="fas fa-clock"></i> {{ $notification->created_at->diffForHumans() }}
                                </small>
                            </div>
                            <div class="col-md-2 text-end">
                                @if(!$notification->is_read)
                                    <form action="{{ route('seeker.notifications.read', $notification) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-primary">Mark as Read</button>
                                    </form>
                                @endif
                                @if($notification->job_id)
                                    <a href="{{ route('seeker.jobs.show', $notification->job_id) }}" class="btn btn-sm btn-info">
                                        View Job
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="alert alert-info" role="alert">
                    <i class="fas fa-info-circle"></i> No notifications yet. You'll receive notifications when new jobs matching your profile are posted!
                </div>
            @endforelse

            <div class="mt-4">
                {{ $notifications->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
