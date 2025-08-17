@extends('layouts.freelancer')

@section('title', 'My Projects - AS-Tech Community')

@section('dashboard_content')
<div class="dashboard__content">
    <div class="row y-gap-30">
        <div class="col-12">
            <h1 class="text-30 lh-12 fw-700">My Projects</h1>
            <p class="text-15 text-light-1">Track your freelance projects and their progress</p>
        </div>
    </div>

    <div class="row pt-30">
        <div class="col-12">
            <div class="rounded-16 bg-white -dark-bg-dark-1 shadow-4">
                <div class="d-flex items-center py-20 px-30 border-bottom-light">
                    <h2 class="text-17 lh-1 fw-500">Project Overview</h2>
                </div>
                
                <div class="py-60 px-30 text-center">
                    <i class="icon-book-open text-60 text-light-1 mb-20"></i>
                    <h3 class="text-20 fw-500 mb-10">Projects Coming Soon!</h3>
                    <p class="text-15 text-light-1 mb-30">We're building an awesome project management system for freelancers. Stay tuned!</p>
                    
                    <div class="row justify-center">
                        <div class="col-auto">
                            <a href="{{ route('freelancer.dashboard') }}" class="button -md -purple-1 text-white">
                                Back to Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Future Features Preview -->
    <div class="row pt-50">
        <div class="col-12">
            <div class="rounded-16 bg-white -dark-bg-dark-1 shadow-4">
                <div class="d-flex items-center py-20 px-30 border-bottom-light">
                    <h2 class="text-17 lh-1 fw-500">Upcoming Features</h2>
                </div>
                
                <div class="py-30 px-30">
                    <div class="row y-gap-30">
                        <div class="col-lg-4">
                            <div class="featureCard -type-1 text-center">
                                <div class="featureCard__icon mb-20">
                                    <div class="size-60 rounded-full bg-green-1 d-flex items-center justify-center mx-auto">
                                        <i class="icon-folder text-24 text-white"></i>
                                    </div>
                                </div>
                                <div class="featureCard__content">
                                    <h4 class="text-17 fw-500 mb-10">Project Management</h4>
                                    <p class="text-14 text-light-1">
                                        Organize and track your freelance projects with milestones, deadlines, and client communication.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="featureCard -type-1 text-center">
                                <div class="featureCard__icon mb-20">
                                    <div class="size-60 rounded-full bg-blue-1 d-flex items-center justify-center mx-auto">
                                        <i class="icon-clock text-24 text-white"></i>
                                    </div>
                                </div>
                                <div class="featureCard__content">
                                    <h4 class="text-17 fw-500 mb-10">Time Tracking</h4>
                                    <p class="text-14 text-light-1">
                                        Track time spent on projects with built-in timer and generate professional timesheets.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="featureCard -type-1 text-center">
                                <div class="featureCard__icon mb-20">
                                    <div class="size-60 rounded-full bg-orange-1 d-flex items-center justify-center mx-auto">
                                        <i class="icon-dollar text-24 text-white"></i>
                                    </div>
                                </div>
                                <div class="featureCard__content">
                                    <h4 class="text-17 fw-500 mb-10">Invoice Management</h4>
                                    <p class="text-14 text-light-1">
                                        Create and send professional invoices, track payments, and manage your freelance finances.
                                    </p>
                                </div>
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
.size-60 {
    width: 60px;
    height: 60px;
}

.bg-green-1 { background-color: #05a34a; }
.bg-blue-1 { background-color: #3b82f6; }
.bg-orange-1 { background-color: #f97316; }
</style>
@endpush
