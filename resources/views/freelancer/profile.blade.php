@extends('layouts.freelancer')

@section('title', 'My Profile - AS-Tech Community')

@section('dashboard_content')
<div class="dashboard__content">
    <div class="row y-gap-30">
        <div class="col-12">
            <h1 class="text-30 lh-12 fw-700">My Profile</h1>
            <p class="text-15 text-light-1">Manage your profile information and settings</p>
        </div>
    </div>

    <div class="row pt-30">
        <div class="col-12">
            <div class="rounded-16 bg-white -dark-bg-dark-1 shadow-4">
                <div class="d-flex items-center py-20 px-30 border-bottom-light">
                    <h2 class="text-17 lh-1 fw-500">Profile Information</h2>
                </div>
                
                <div class="py-30 px-30">
                    <form action="{{ route('freelancer.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Profile Picture -->
                        <div class="row y-gap-20">
                            <div class="col-12">
                                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Profile Picture</label>
                                <div class="d-flex items-center x-gap-20">
                                    @if($freelancer->picture)
                                        <img id="current-picture" src="{{ asset('storage/' . $freelancer->picture) }}" alt="Profile" class="size-80 rounded-8 object-cover">
                                    @else
                                        <div id="current-picture" class="size-80 rounded-8 bg-purple-1 d-flex items-center justify-center">
                                            <div class="text-white text-24 fw-500">
                                                {{ strtoupper(substr($freelancer->name, 0, 1)) }}
                                            </div>
                                        </div>
                                    @endif
                                    
                                    <div>
                                        <input type="file" name="picture" id="picture-input" accept="image/*" class="d-none" onchange="previewImage(event)">
                                        <button type="button" class="button -sm -outline-purple-1 text-purple-1" onclick="document.getElementById('picture-input').click()">
                                            Change Photo
                                        </button>
                                        <div class="text-13 text-light-1 mt-5">JPG, PNG or GIF (max 2MB)</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Basic Information -->
                        <div class="border-top-light pt-30 mt-30">
                            <div class="row y-gap-20">
                                <div class="col-lg-6">
                                    <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Full Name *</label>
                                    <input type="text" name="name" value="{{ old('name', $freelancer->name) }}" required class="form-control">
                                </div>

                                <div class="col-lg-6">
                                    <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Phone Number *</label>
                                    <input type="text" name="phone" value="{{ old('phone', $freelancer->phone) }}" required class="form-control">
                                </div>

                                <div class="col-lg-6">
                                    <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Email Address</label>
                                    <input type="email" value="{{ $freelancer->email }}" readonly class="form-control bg-light-7 cursor-not-allowed" title="Email cannot be changed">
                                </div>

                                <div class="col-lg-6">
                                    <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Profession/Title</label>
                                    <input type="text" name="profession" value="{{ old('profession', $freelancer->profession) }}" placeholder="e.g. Full Stack Developer" class="form-control">
                                </div>

                                <div class="col-lg-6">
                                    <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Location/Region</label>
                                    <input type="text" name="region" value="{{ old('region', $freelancer->region) }}" placeholder="e.g. New York, USA" class="form-control">
                                </div>
                            </div>
                        </div>

                        <!-- About Section -->
                        <div class="border-top-light pt-30 mt-30">
                            <div class="row y-gap-20">
                                <div class="col-12">
                                    <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">About Me *</label>
                                    <textarea name="about" rows="6" required class="form-control" placeholder="Tell us about your experience, skills, and what makes you unique...">{{ old('about', $freelancer->about) }}</textarea>
                                    <div class="text-13 text-light-1 mt-5">Minimum 50 characters. This will be visible to potential clients.</div>
                                </div>
                            </div>
                        </div>

                        <!-- Portfolio & Social Links -->
                        <div class="border-top-light pt-30 mt-30">
                            <h3 class="text-20 fw-500 mb-20">Portfolio & Social Links</h3>
                            
                            <div class="row y-gap-20">
                                <div class="col-lg-6">
                                    <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Portfolio Website</label>
                                    <input type="url" name="portfolio_link" value="{{ old('portfolio_link', $freelancer->portfolio_link) }}" placeholder="https://yourportfolio.com" class="form-control">
                                </div>

                                <div class="col-lg-6">
                                    <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">LinkedIn Profile</label>
                                    <input type="text" name="linkedin" value="{{ old('linkedin', $freelancer->linkedin) }}" placeholder="linkedin.com/in/yourprofile" class="form-control">
                                </div>

                                <div class="col-lg-6">
                                    <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Fiverr Profile</label>
                                    <input type="text" name="fiverr" value="{{ old('fiverr', $freelancer->fiverr) }}" placeholder="fiverr.com/yourprofile" class="form-control">
                                </div>

                                <div class="col-lg-6">
                                    <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Upwork Profile</label>
                                    <input type="text" name="upwork" value="{{ old('upwork', $freelancer->upwork) }}" placeholder="upwork.com/freelancers/yourprofile" class="form-control">
                                </div>

                                <div class="col-lg-6">
                                    <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Facebook Profile</label>
                                    <input type="text" name="facebook" value="{{ old('facebook', $freelancer->facebook) }}" placeholder="facebook.com/yourprofile" class="form-control">
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="border-top-light pt-30 mt-30">
                            <div class="row">
                                <div class="col-auto">
                                    <button type="submit" class="button -md -purple-1 text-white">
                                        <i class="icon-check mr-10"></i>
                                        Update Profile
                                    </button>
                                </div>
                                <div class="col-auto">
                                    <a href="{{ route('freelancer.dashboard') }}" class="button -md -outline-purple-1 text-purple-1">
                                        Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #e1e5e9;
    border-radius: 8px;
    font-size: 14px;
    line-height: 1.5;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.form-control:focus {
    outline: 0;
    border-color: #6440fb;
    box-shadow: 0 0 0 0.2rem rgba(100, 64, 251, 0.25);
}

.form-control.bg-light-7 {
    background-color: #f8f9fa;
}

.cursor-not-allowed {
    cursor: not-allowed;
}

.size-80 {
    width: 80px;
    height: 80px;
}

.object-cover {
    object-fit: cover;
}

.rounded-8 {
    border-radius: 8px;
}

.border-top-light {
    border-top: 1px solid #f0f0f0;
}
</style>
@endpush

@push('scripts')
<script>
function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const currentPicture = document.getElementById('current-picture');
            currentPicture.innerHTML = `<img src="${e.target.result}" alt="Profile Preview" class="size-80 rounded-8 object-cover">`;
        };
        reader.readAsDataURL(file);
    }
}
</script>
@endpush
