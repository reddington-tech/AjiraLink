@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2><i class="fas fa-user-circle"></i> My Profile</h2>
        </div>
    </div>

    <!-- Profile Completion -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Profile Completion Status</h5>
                    <div class="progress mb-3" style="height: 25px;">
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: {{ $profileSummary['completion_percentage'] }}%;" 
                             aria-valuenow="{{ $profileSummary['completion_percentage'] }}" 
                             aria-valuemin="0" aria-valuemax="100">
                            {{ $profileSummary['completion_percentage'] }}%
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Personal Information -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-center">
                @if($profileSummary['profile']->profile_photo)
                    <img src="{{ asset('storage/' . $profileSummary['profile']->profile_photo) }}" class="card-img-top" style="height: 250px; object-fit: cover;">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 250px;">
                        <i class="fas fa-user" style="font-size: 5rem; color: #ccc;"></i>
                    </div>
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ auth()->user()->name }}</h5>
                    <p class="text-muted">{{ auth()->user()->email }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Personal Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('seeker.profile.update-personal') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label">First Name</label>
                                <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" value="{{ $profileSummary['profile']->first_name ?? '' }}" required>
                                @error('first_name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label">Last Name</label>
                                <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" value="{{ $profileSummary['profile']->last_name ?? '' }}" required>
                                @error('last_name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="national_id" class="form-label">National ID (Optional)</label>
                                <input type="text" class="form-control @error('national_id') is-invalid @enderror" id="national_id" name="national_id" value="{{ $profileSummary['profile']->national_id ?? '' }}">
                                @error('national_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="county" class="form-label">County</label>
                                <input type="text" class="form-control @error('county') is-invalid @enderror" id="county" name="county" value="{{ $profileSummary['profile']->county ?? '' }}" required>
                                @error('county') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="gender" class="form-label">Gender</label>
                                <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ ($profileSummary['profile']->gender ?? '') === 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ ($profileSummary['profile']->gender ?? '') === 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ ($profileSummary['profile']->gender ?? '') === 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('gender') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="date_of_birth" class="form-label">Date of Birth</label>
                                <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" id="date_of_birth" name="date_of_birth" value="{{ $profileSummary['profile']->date_of_birth ? $profileSummary['profile']->date_of_birth->format('Y-m-d') : '' }}" required>
                                @error('date_of_birth') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="bio" class="form-label">Bio</label>
                            <textarea class="form-control @error('bio') is-invalid @enderror" id="bio" name="bio" rows="3">{{ $profileSummary['profile']->bio ?? '' }}</textarea>
                            @error('bio') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="profile_photo" class="form-label">Profile Photo</label>
                            <input type="file" class="form-control @error('profile_photo') is-invalid @enderror" id="profile_photo" name="profile_photo" accept="image/*">
                            @error('profile_photo') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Education, Experience, Skills, Documents Sections -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-graduation-cap"></i> Education</h5>
                </div>
                <div class="card-body">
                    @if($profileSummary['education'])
                        <div class="mb-3">
                            <strong>{{ $profileSummary['education']->getLevelLabel() }} in {{ $profileSummary['education']->field_of_study }}</strong>
                            <p class="text-muted mb-0">{{ $profileSummary['education']->institution }} ({{ $profileSummary['education']->graduation_year }})</p>
                        </div>
                    @else
                        <p class="text-muted">No education added yet</p>
                    @endif

                    <form action="{{ route('seeker.profile.add-education') }}" method="POST" class="mt-3">
                        @csrf
                        <div class="mb-3">
                            <label for="level" class="form-label">Education Level</label>
                            <select class="form-select @error('level') is-invalid @enderror" id="level" name="level" required>
                                <option value="">Select Level</option>
                                @foreach(\App\Models\Education::levels() as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('level') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="field_of_study" class="form-label">Field of Study</label>
                            <input type="text" class="form-control @error('field_of_study') is-invalid @enderror" id="field_of_study" name="field_of_study" required>
                            @error('field_of_study') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="institution" class="form-label">Institution</label>
                            <input type="text" class="form-control @error('institution') is-invalid @enderror" id="institution" name="institution" required>
                            @error('institution') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="graduation_year" class="form-label">Graduation Year</label>
                            <input type="number" class="form-control @error('graduation_year') is-invalid @enderror" id="graduation_year" name="graduation_year" min="1950" max="{{ now()->year }}" required>
                            @error('graduation_year') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">Add Education</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-briefcase"></i> Experience</h5>
                </div>
                <div class="card-body">
                    @if($profileSummary['experience']->count() > 0)
                        @foreach($profileSummary['experience'] as $exp)
                            <div class="mb-3">
                                <strong>{{ $exp->job_title }}</strong>
                                <p class="text-muted mb-0">{{ $exp->company_name }} - {{ $exp->years_of_experience }} years</p>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted">No experience added yet</p>
                    @endif

                    <form action="{{ route('seeker.profile.add-experience') }}" method="POST" class="mt-3">
                        @csrf
                        <div class="mb-3">
                            <label for="job_title" class="form-label">Job Title</label>
                            <input type="text" class="form-control @error('job_title') is-invalid @enderror" id="job_title" name="job_title" required>
                            @error('job_title') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="company_name" class="form-label">Company Name</label>
                            <input type="text" class="form-control @error('company_name') is-invalid @enderror" id="company_name" name="company_name" required>
                            @error('company_name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="years_of_experience" class="form-label">Years of Experience</label>
                            <input type="number" class="form-control @error('years_of_experience') is-invalid @enderror" id="years_of_experience" name="years_of_experience" min="0" max="100" required>
                            @error('years_of_experience') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">Add Experience</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Skills -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-star"></i> Skills</h5>
                </div>
                <div class="card-body">
                    @if(count($userSkillIds) > 0)
                        <div class="mb-3">
                            @foreach($allSkills->whereIn('id', $userSkillIds) as $skill)
                                <span class="badge bg-info">{{ $skill->name }}</span>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">No skills added yet</p>
                    @endif

                    <form action="{{ route('seeker.profile.add-skills') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="skills" class="form-label">Select Your Skills</label>
                            <select class="form-select @error('skills') is-invalid @enderror" id="skills" name="skills[]" multiple>
                                @foreach($allSkills as $skill)
                                    <option value="{{ $skill->id }}" {{ in_array($skill->id, $userSkillIds) ? 'selected' : '' }}>{{ $skill->name }}</option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">Hold Ctrl (Cmd on Mac) to select multiple skills</small>
                            @error('skills') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                        <button type="submit" class="btn btn-success">Update Skills</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Documents -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-file-upload"></i> Documents</h5>
                </div>
                <div class="card-body">
                    @if($profileSummary['documents']->count() > 0)
                        <ul class="list-group mb-3">
                            @foreach($profileSummary['documents'] as $document)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fas fa-file-pdf"></i>
                                        {{ $document->getTypeLabel() }}
                                    </div>
                                    <small class="text-muted">{{ $document->created_at->format('M d, Y') }}</small>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted mb-3">No documents uploaded yet</p>
                    @endif

                    <form action="{{ route('seeker.profile.upload-document') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="type" class="form-label">Document Type</label>
                            <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                <option value="">Select Document Type</option>
                                @foreach(\App\Models\Document::types() as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('type') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="file" class="form-label">Upload File (PDF, DOC, DOCX - Max 5MB)</label>
                            <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file" accept=".pdf,.doc,.docx" required>
                            @error('file') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                        <button type="submit" class="btn btn-info">Upload Document</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
