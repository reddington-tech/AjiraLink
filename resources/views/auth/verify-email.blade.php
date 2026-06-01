@extends('layouts.app')

@section('title', 'Verify Email')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-envelope"></i> Verify Your Email</h5>
                </div>
                <div class="card-body">
                    @if (session('status') === 'verification-link-sent')
                        <div class="alert alert-success" role="alert">
                            A new verification link has been sent to your email address.
                        </div>
                    @endif

                    <p class="text-muted mb-3">
                        Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? 
                        If you didn't receive the email, we will gladly send you another.
                    </p>

                    <form action="{{ route('verification.send') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100 mb-3">
                            <i class="fas fa-envelope"></i> Resend Verification Email
                        </button>
                    </form>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary w-100">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
