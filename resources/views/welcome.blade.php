@extends('layouts.app')

@section('title', 'Welcome to AjiraLink')

@section('content')
<div class="container mt-5">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="display-4 mb-4">Welcome to <span style="color: #2ecc71;">AjiraLink</span></h1>
            <p class="lead mb-4">Connecting Skills to Opportunities</p>
            <p class="mb-4">AjiraLink is a modern job-matching platform designed to connect unemployed youth with opportunities that match their skills and qualifications.</p>

            <div class="mb-4">
                <h5>Why Choose AjiraLink?</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-check" style="color: #2ecc71;"></i> Smart Job Matching Algorithm</li>
                    <li class="mb-2"><i class="fas fa-check" style="color: #2ecc71;"></i> Automatic Email Notifications</li>
                    <li class="mb-2"><i class="fas fa-check" style="color: #2ecc71;"></i> Complete Profile Management</li>
                    <li class="mb-2"><i class="fas fa-check" style="color: #2ecc71;"></i> Real-time Job Alerts</li>
                </ul>
            </div>

            @guest
                <div class="d-flex gap-3">
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Get Started</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg">Login</a>
                </div>
            @endguest
        </div>
        <div class="col-md-6">
            <img src="https://via.placeholder.com/400x400?text=AjiraLink" alt="AjiraLink" class="img-fluid rounded">
        </div>
    </div>
</div>
@endsection
