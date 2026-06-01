@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="mb-0"><i class="fas fa-chart-line"></i> Admin Dashboard</h2>
            <small class="text-muted">Welcome back, {{ auth()->user()->name }}!</small>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <i class="fas fa-users" style="font-size: 2rem; color: #3498db;"></i>
                <h3>{{ $totalUsers }}</h3>
                <p>Total Job Seekers</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <i class="fas fa-briefcase" style="font-size: 2rem; color: #2ecc71;"></i>
                <h3>{{ $totalJobs }}</h3>
                <p>Published Jobs</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <i class="fas fa-link" style="font-size: 2rem; color: #e74c3c;"></i>
                <h3>{{ $totalMatches }}</h3>
                <p>Total Matches</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <i class="fas fa-envelope" style="font-size: 2rem; color: #f39c12;"></i>
                <h3>{{ $emailsSent }}</h3>
                <p>Emails Sent</p>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-user-plus"></i> Recent Registrations
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentRegistrations as $registration)
                                    <tr>
                                        <td>{{ $registration->name }}</td>
                                        <td>{{ $registration->email }}</td>
                                        <td>{{ $registration->created_at->diffForHumans() }}</td>
                                        <td>
                                            <span class="badge bg-success">Active</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No recent registrations</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-tasks"></i> Quick Actions
                </div>
                <div class="card-body">
                    <a href="{{ route('admin.jobs.create') }}" class="btn btn-primary btn-sm mb-2 w-100">
                        <i class="fas fa-plus"></i> Post New Job
                    </a>
                    <a href="{{ route('admin.jobs.index') }}" class="btn btn-info btn-sm mb-2 w-100">
                        <i class="fas fa-briefcase"></i> Manage Jobs
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-warning btn-sm mb-2 w-100">
                        <i class="fas fa-users"></i> Manage Users
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
