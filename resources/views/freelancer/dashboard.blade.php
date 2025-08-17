@extends('layouts.freelancer')

@section('title', 'Freelancer Dashboard - AS-Tech Community')

@section('dashboard_content')
<div class="dashboard__content">
    <div class="row y-gap-30">
        <div class="col-12">
            <h1 class="text-30 lh-12 fw-700">Dashboard</h1>
            <p class="text-15 text-light-1">Welcome back, {{ $freelancer->name }}!</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row y-gap-30 pt-30">
        <div class="col-lg-3 col-md-6">
            <div class="dashboardCard">
                <div class="dashboardCard__content">
                    <h4 class="dashboardCard__title text-17 fw-500">Profile Completion</h4>
                    <div class="dashboardCard__number text-30 lh-13 fw-700">{{ $stats['profile_completion'] }}%</div>
                    <div class="progress mt-15">
                        <div class="progress-bar bg-purple-1" style="width: {{ $stats['profile_completion'] }}%"></div>
                    </div>
                </div>
                <div class="dashboardCard__icon bg-purple-1">
                    <i class="icon-person text-24 text-white"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="dashboardCard">
                <div class="dashboardCard__content">
                    <h4 class="dashboardCard__title text-17 fw-500">Skills</h4>
                    <div class="dashboardCard__number text-30 lh-13 fw-700">{{ $stats['skills_count'] }}</div>
                </div>
                <div class="dashboardCard__icon bg-green-1">
                    <i class="icon-play text-24 text-white"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="dashboardCard">
                <div class="dashboardCard__content">
                    <h4 class="dashboardCard__title text-17 fw-500">Projects</h4>
                    <div class="dashboardCard__number text-30 lh-13 fw-700">{{ $stats['projects_completed'] }}</div>
                </div>
                <div class="dashboardCard__icon bg-yellow-1">
                    <i class="icon-book-open text-24 text-white"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="dashboardCard">
                <div class="dashboardCard__content">
                    <h4 class="dashboardCard__title text-17 fw-500">Reviews</h4>
                    <div class="dashboardCard__number text-30 lh-13 fw-700">{{ $stats['reviews_count'] }}</div>
                </div>
                <div class="dashboardCard__icon bg-red-1">
                    <i class="icon-star text-24 text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Overview -->
    <div class="row y-gap-30 pt-50">
        <div class="col-lg-8">
            <div class="rounded-16 bg-white -dark-bg-dark-1 shadow-4 h-100">
                <div class="d-flex items-center py-20 px-30 border-bottom-light">
                    <h2 class="text-17 lh-1 fw-500">Profile Overview</h2>
                    <a href="{{ route('freelancer.profile') }}" class="text-purple-1 ml-auto">Edit Profile</a>
                </div>
                <div class="py-30 px-30">
                    <div class="row y-gap-20">
                        <div class="col-auto">
                            @if($freelancer->picture)
                                <img src="{{ asset('storage/' . $freelancer->picture) }}" alt="Profile" class="size-80 rounded-8">
                            @else
                                <div class="size-80 rounded-8 bg-purple-1 d-flex items-center justify-center">
                                    <div class="text-white text-24 fw-500">
                                        {{ strtoupper(substr($freelancer->name, 0, 1)) }}
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="col">
                            <h4 class="text-17 fw-500">{{ $freelancer->name }}</h4>
                            <div class="text-14 text-light-1 mt-5">{{ $freelancer->profession ?? 'No profession specified' }}</div>
                            <div class="text-14 text-light-1">{{ $freelancer->region ?? 'No location specified' }}</div>
                            
                            @if($freelancer->about)
                                <div class="mt-15">
                                    <p class="text-15">{{ Str::limit($freelancer->about, 200) }}</p>
                                </div>
                            @endif

                            @if($freelancer->skills && count($freelancer->skills) > 0)
                                <div class="mt-15">
                                    <div class="d-flex flex-wrap x-gap-10 y-gap-10">
                                        @foreach(array_slice($freelancer->skills, 0, 5) as $skill)
                                            <div class="px-15 py-5 bg-light-7 rounded-8">
                                                <div class="text-13 fw-500">{{ $skill }}</div>
                                            </div>
                                        @endforeach
                                        @if(count($freelancer->skills) > 5)
                                            <div class="px-15 py-5 bg-purple-1 rounded-8">
                                                <div class="text-13 fw-500 text-white">+{{ count($freelancer->skills) - 5 }} more</div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="rounded-16 bg-white -dark-bg-dark-1 shadow-4 h-100">
                <div class="d-flex items-center py-20 px-30 border-bottom-light">
                    <h2 class="text-17 lh-1 fw-500">Quick Actions</h2>
                </div>
                <div class="py-30 px-30">
                    <div class="y-gap-15">
                        <a href="{{ route('freelancer.profile') }}" class="button -md -outline-purple-1 text-purple-1 w-1/1">
                            Update Profile
                        </a>
                        <a href="{{ route('freelancer.skills') }}" class="button -md -outline-purple-1 text-purple-1 w-1/1">
                            Manage Skills
                        </a>
                        <a href="{{ route('freelancers') }}" class="button -md -purple-1 text-white w-1/1" target="_blank">
                            View Public Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity / Tips Section -->
    <div class="row y-gap-30 pt-50">
        <div class="col-12">
            <div class="rounded-16 bg-white -dark-bg-dark-1 shadow-4">
                <div class="d-flex items-center py-20 px-30 border-bottom-light">
                    <h2 class="text-17 lh-1 fw-500">Tips for Success</h2>
                </div>
                <div class="py-30 px-30">
                    <div class="row y-gap-20">
                        <div class="col-lg-4">
                            <div class="text-center">
                                <div class="size-60 rounded-full bg-green-1 d-flex items-center justify-center mx-auto mb-15">
                                    <i class="icon-check text-24 text-white"></i>
                                </div>
                                <h5 class="text-16 fw-500 mb-10">Complete Your Profile</h5>
                                <p class="text-14 text-light-1">Add a professional photo, detailed bio, and showcase your skills to attract more clients.</p>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="text-center">
                                <div class="size-60 rounded-full bg-blue-1 d-flex items-center justify-center mx-auto mb-15">
                                    <i class="icon-star text-24 text-white"></i>
                                </div>
                                <h5 class="text-16 fw-500 mb-10">Build Your Reputation</h5>
                                <p class="text-14 text-light-1">Deliver high-quality work consistently to earn positive reviews and build long-term client relationships.</p>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="text-center">
                                <div class="size-60 rounded-full bg-orange-1 d-flex items-center justify-center mx-auto mb-15">
                                    <i class="icon-message text-24 text-white"></i>
                                </div>
                                <h5 class="text-16 fw-500 mb-10">Stay Active</h5>
                                <p class="text-14 text-light-1">Regularly update your skills, respond to messages quickly, and keep your availability status current.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.dashboardCard {
    position: relative;
    padding: 30px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    overflow: hidden;
}

.dashboardCard__icon {
    position: absolute;
    top: 20px;
    right: 20px;
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.dashboardCard__content {
    position: relative;
    z-index: 2;
}

.progress {
    height: 6px;
    background-color: #f1f1f1;
    border-radius: 3px;
    overflow: hidden;
}

.progress-bar {
    height: 100%;
    border-radius: 3px;
    transition: width 0.3s ease;
}

.size-80 {
    width: 80px;
    height: 80px;
}

.size-60 {
    width: 60px;
    height: 60px;
}

.bg-green-1 { background-color: #05a34a; }
.bg-yellow-1 { background-color: #f59e0b; }
.bg-red-1 { background-color: #dc2626; }
.bg-blue-1 { background-color: #3b82f6; }
.bg-orange-1 { background-color: #f97316; }

.rounded-8 {
    border-radius: 8px;
}
</style>
@endpush
