@extends('layouts.app')

@section('title', 'User Details')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary mb-3">
                <i class="fas fa-arrow-left"></i> Back
            </a>
            <h2>{{ $user->name }}</h2>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-body text-center">
                    @if($user->profile->profile_photo)
                        <img src="{{ asset('storage/' . $user->profile->profile_photo) }}" class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                    @else
                        <div class="bg-light rounded-circle mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 150px; height: 150px;">
                            <i class="fas fa-user" style="font-size: 3rem; color: #ccc;"></i>
                        </div>
                    @endif
                    <h5>{{ $user->name }}</h5>
                    <p class="text-muted">{{ $user->email }}</p>
                    @if($user->status === 'active')
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Suspended</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Personal Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>Phone:</strong>
                            <p>{{ $user->phone_number ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>National ID:</strong>
                            <p>{{ $user->profile->national_id ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>County:</strong>
                            <p>{{ $user->profile->county ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Gender:</strong>
                            <p>{{ ucfirst($user->profile->gender ?? 'N/A') }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Date of Birth:</strong>
                            <p>{{ $user->profile->date_of_birth ? $user->profile->date_of_birth->format('M d, Y') : 'N/A' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Registered:</strong>
                            <p>{{ $user->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            @if($user->education->count() > 0)
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Education</h5>
                    </div>
                    <div class="card-body">
                        @foreach($user->education as $edu)
                            <div class="mb-3">
                                <strong>{{ $edu->getLevelLabel() }} in {{ $edu->field_of_study }}</strong>
                                <p class="text-muted mb-0">{{ $edu->institution }} ({{ $edu->graduation_year }})</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($user->skills->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Skills</h5>
                    </div>
                    <div class="card-body">
                        @foreach($user->skills as $skill)
                            <span class="badge bg-info">{{ $skill->skill->name }}</span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
