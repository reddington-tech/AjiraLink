<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\JobManagementController;
use App\Http\Controllers\JobSeeker\DashboardController as JobSeekerDashboardController;
use App\Http\Controllers\JobSeeker\ProfileController;
use App\Http\Controllers\JobSeeker\JobSearchController;

Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes (Laravel Breeze)
require __DIR__ . '/auth.php';

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // User Management
    Route::get('users', [UserManagementController::class, 'index'])->name('users.index');
    Route::get('users/{user}', [UserManagementController::class, 'show'])->name('users.show');
    Route::post('users/{user}/suspend', [UserManagementController::class, 'suspend'])->name('users.suspend');
    Route::post('users/{user}/activate', [UserManagementController::class, 'activate'])->name('users.activate');

    // Job Management
    Route::resource('jobs', JobManagementController::class);
    Route::post('jobs/{job}/publish', [JobManagementController::class, 'publish'])->name('jobs.publish');
    Route::post('jobs/{job}/close', [JobManagementController::class, 'close'])->name('jobs.close');
});

// Job Seeker Routes
Route::middleware(['auth', 'job_seeker'])->prefix('seeker')->name('seeker.')->group(function () {
    Route::get('dashboard', [JobSeekerDashboardController::class, 'index'])->name('dashboard');

    // Profile Management
    Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('profile/personal-info', [ProfileController::class, 'updatePersonalInfo'])->name('profile.update-personal');
    Route::post('profile/education', [ProfileController::class, 'addEducation'])->name('profile.add-education');
    Route::post('profile/experience', [ProfileController::class, 'addExperience'])->name('profile.add-experience');
    Route::post('profile/skills', [ProfileController::class, 'addSkills'])->name('profile.add-skills');
    Route::post('profile/document', [ProfileController::class, 'uploadDocument'])->name('profile.upload-document');

    // Job Search
    Route::get('jobs', [JobSearchController::class, 'index'])->name('jobs.index');
    Route::get('jobs/{job}', [JobSearchController::class, 'show'])->name('jobs.show');
    Route::get('notifications', [JobSearchController::class, 'notifications'])->name('notifications.index');
    Route::post('notifications/{notification}/read', [JobSearchController::class, 'markNotificationAsRead'])->name('notifications.read');
});
