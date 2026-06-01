@extends('layouts.app')

@section('title', 'Edit Job')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <a href="{{ route('admin.jobs.index') }}" class="btn btn-secondary mb-3">
                <i class="fas fa-arrow-left"></i> Back
            </a>
            <h2><i class="fas fa-edit"></i> Edit Job</h2>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.jobs.update', $job) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="title" class="form-label">Job Title *</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ $job->title }}" required>
                            @error('title') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="organization" class="form-label">Organization *</label>
                                <input type="text" class="form-control @error('organization') is-invalid @enderror" id="organization" name="organization" value="{{ $job->organization }}" required>
                                @error('organization') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="location" class="form-label">Location *</label>
                                <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ $job->location }}" required>
                                @error('location') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="job_category" class="form-label">Job Category *</label>
                                <input type="text" class="form-control @error('job_category') is-invalid @enderror" id="job_category" name="job_category" value="{{ $job->job_category }}" required>
                                @error('job_category') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="job_type" class="form-label">Job Type *</label>
                                <select class="form-select @error('job_type') is-invalid @enderror" id="job_type" name="job_type" required>
                                    <option value="">Select Job Type</option>
                                    @foreach($jobTypes as $value => $label)
                                        <option value="{{ $value }}" {{ $job->job_type === $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('job_type') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description *</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5" required>{{ $job->description }}</textarea>
                            @error('description') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="minimum_education_level" class="form-label">Minimum Education Level *</label>
                                <select class="form-select @error('minimum_education_level') is-invalid @enderror" id="minimum_education_level" name="minimum_education_level" required>
                                    <option value="">Select Education Level</option>
                                    @foreach($educationLevels as $value => $label)
                                        <option value="{{ $value }}" {{ $job->minimum_education_level === $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('minimum_education_level') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="required_field_of_study" class="form-label">Required Field of Study</label>
                                <input type="text" class="form-control @error('required_field_of_study') is-invalid @enderror" id="required_field_of_study" name="required_field_of_study" value="{{ $job->required_field_of_study }}">
                                @error('required_field_of_study') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="years_of_experience_required" class="form-label">Years of Experience Required *</label>
                                <input type="number" class="form-control @error('years_of_experience_required') is-invalid @enderror" id="years_of_experience_required" name="years_of_experience_required" value="{{ $job->years_of_experience_required }}" min="0" required>
                                @error('years_of_experience_required') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="application_deadline" class="form-label">Application Deadline *</label>
                                <input type="date" class="form-control @error('application_deadline') is-invalid @enderror" id="application_deadline" name="application_deadline" value="{{ $job->application_deadline->format('Y-m-d') }}" required>
                                @error('application_deadline') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="application_link" class="form-label">Application Link</label>
                            <input type="url" class="form-control @error('application_link') is-invalid @enderror" id="application_link" name="application_link" value="{{ $job->application_link }}">
                            @error('application_link') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="skills" class="form-label">Required Skills</label>
                            <select class="form-select @error('skills') is-invalid @enderror" id="skills" name="skills[]" multiple>
                                @foreach($skills as $skill)
                                    <option value="{{ $skill->id }}" {{ in_array($skill->id, $jobSkills) ? 'selected' : '' }}>{{ $skill->name }}</option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">Hold Ctrl (Cmd on Mac) to select multiple skills</small>
                            @error('skills') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Job
                            </button>
                            <a href="{{ route('admin.jobs.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
