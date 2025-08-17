@extends('layouts.client')

@section('title', 'Client Dashboard - AS-Tech Community')

@section('dashboard_content')
<div class="dashboard__content">
    <div class="row y-gap-30">
        <div class="col-12">
            <h1 class="text-30 lh-12 fw-700">Client Dashboard</h1>
            <p class="text-15 text-light-1">Welcome back, {{ $client->name }}!</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row y-gap-30 pt-30">
        <div class="col-lg-3 col-md-6">
            <div class="dashboardCard">
                <div class="dashboardCard__content">
                    <h4 class="dashboardCard__title text-17 fw-500">Total Projects</h4>
                    <div class="dashboardCard__number text-30 lh-13 fw-700">{{ $stats['total_projects'] }}</div>
                </div>
                <div class="dashboardCard__icon bg-purple-1">
                    <i class="icon-book-open text-24 text-white"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="dashboardCard">
                <div class="dashboardCard__content">
                    <h4 class="dashboardCard__title text-17 fw-500">Active Projects</h4>
                    <div class="dashboardCard__number text-30 lh-13 fw-700">{{ $stats['active_projects'] }}</div>
                </div>
                <div class="dashboardCard__icon bg-blue-1">
                    <i class="icon-play text-24 text-white"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="dashboardCard">
                <div class="dashboardCard__content">
                    <h4 class="dashboardCard__title text-17 fw-500">Pending Applications</h4>
                    <div class="dashboardCard__number text-30 lh-13 fw-700">{{ $stats['pending_applications'] }}</div>
                </div>
                <div class="dashboardCard__icon bg-yellow-1">
                    <i class="icon-person text-24 text-white"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="dashboardCard">
                <div class="dashboardCard__content">
                    <h4 class="dashboardCard__title text-17 fw-500">Completed</h4>
                    <div class="dashboardCard__number text-30 lh-13 fw-700">{{ $stats['completed_projects'] }}</div>
                </div>
                <div class="dashboardCard__icon bg-green-1">
                    <i class="icon-check text-24 text-white"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Projects -->
    <div class="row y-gap-30 pt-50">
        <div class="col-lg-8">
            <div class="rounded-16 bg-white -dark-bg-dark-1 shadow-4 h-100">
                <div class="d-flex items-center py-20 px-30 border-bottom-light">
                    <h2 class="text-17 lh-1 fw-500">Recent Projects</h2>
                    <a href="{{ route('client.projects') }}" class="text-purple-1 ml-auto">View All</a>
                </div>
                <div class="py-30 px-30">
                    @if($recentProjects->count() > 0)
                        <div class="y-gap-20">
                            @foreach($recentProjects as $project)
                                <div class="d-flex items-center justify-between border-bottom-light pb-15">
                                    <div class="flex-1">
                                        <h5 class="text-16 fw-500 mb-5">{{ $project->title }}</h5>
                                        <div class="d-flex x-gap-15 y-gap-5">
                                            <span class="px-10 py-2 bg-light-7 rounded-6 text-13 fw-500">
                                                {{ $project->category }}
                                            </span>
                                            <span class="px-10 py-2 {{ $project->status_badge_class }} rounded-6 text-13 fw-500">
                                                {{ ucfirst($project->status) }}
                                            </span>
                                        </div>
                                        <div class="text-13 text-light-1 mt-5">
                                            {{ $project->applications->count() }} applications
                                            @if($project->assignedFreelancer)
                                                • Assigned to {{ $project->assignedFreelancer->name }}
                                            @endif
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-16 fw-500">{{ $project->budget_range }}</div>
                                        <div class="text-13 text-light-1">{{ $project->created_at->diffForHumans() }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-40">
                            <i class="icon-book-open text-40 text-light-1 mb-15"></i>
                            <p class="text-16">No projects yet. <a href="{{ route('client.projects.create') }}" class="text-purple-1">Post your first project</a></p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Pending Applications -->
            <div class="rounded-16 bg-white -dark-bg-dark-1 shadow-4 mb-30">
                <div class="d-flex items-center py-20 px-30 border-bottom-light">
                    <h2 class="text-17 lh-1 fw-500">Pending Applications</h2>
                </div>
                <div class="py-30 px-30">
                    @if($pendingApplications->count() > 0)
                        <div class="y-gap-15">
                            @foreach($pendingApplications->take(3) as $application)
                                <div class="d-flex x-gap-15">
                                    <div class="size-40 rounded-full bg-light-7 d-flex items-center justify-center flex-shrink-0">
                                        <div class="text-14 fw-500">
                                            {{ strtoupper(substr($application->freelancer->name, 0, 1)) }}
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <h6 class="text-14 fw-500">{{ $application->freelancer->name }}</h6>
                                        <p class="text-13 text-light-1">Applied to {{ Str::limit($application->project->title, 30) }}</p>
                                        <div class="text-13 text-purple-1">${{ number_format($application->proposed_budget, 2) }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-20">
                            <p class="text-14 text-light-1">No pending applications</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="rounded-16 bg-white -dark-bg-dark-1 shadow-4">
                <div class="d-flex items-center py-20 px-30 border-bottom-light">
                    <h2 class="text-17 lh-1 fw-500">Quick Actions</h2>
                </div>
                <div class="py-30 px-30">
                    <div class="y-gap-15">
                        <a href="{{ route('client.projects.create') }}" class="button -md -purple-1 text-white w-1/1">
                            <i class="icon-plus mr-10"></i>
                            Post New Project
                        </a>
                        <a href="{{ route('client.projects') }}" class="button -md -outline-purple-1 text-purple-1 w-1/1">
                            <i class="icon-book-open mr-10"></i>
                            Manage Projects
                        </a>
                        <a href="{{ route('freelancers') }}" class="button -md -outline-purple-1 text-purple-1 w-1/1" target="_blank">
                            <i class="icon-search mr-10"></i>
                            Browse Freelancers
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tips Section -->
    <div class="row y-gap-30 pt-50">
        <div class="col-12">
            <div class="rounded-16 bg-white -dark-bg-dark-1 shadow-4">
                <div class="d-flex items-center py-20 px-30 border-bottom-light">
                    <h2 class="text-17 lh-1 fw-500">Tips for Hiring Success</h2>
                </div>
                <div class="py-30 px-30">
                    <div class="row y-gap-20">
                        <div class="col-lg-4">
                            <div class="text-center">
                                <div class="size-60 rounded-full bg-blue-1 d-flex items-center justify-center mx-auto mb-15">
                                    <i class="icon-edit text-24 text-white"></i>
                                </div>
                                <h5 class="text-16 fw-500 mb-10">Write Clear Requirements</h5>
                                <p class="text-14 text-light-1">Be specific about your project scope, timeline, and expectations to attract the right freelancers.</p>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="text-center">
                                <div class="size-60 rounded-full bg-green-1 d-flex items-center justify-center mx-auto mb-15">
                                    <i class="icon-star text-24 text-white"></i>
                                </div>
                                <h5 class="text-16 fw-500 mb-10">Review Portfolios</h5>
                                <p class="text-14 text-light-1">Check freelancers' previous work and client reviews to make informed hiring decisions.</p>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="text-center">
                                <div class="size-60 rounded-full bg-orange-1 d-flex items-center justify-center mx-auto mb-15">
                                    <i class="icon-message text-24 text-white"></i>
                                </div>
                                <h5 class="text-16 fw-500 mb-10">Communicate Regularly</h5>
                                <p class="text-14 text-light-1">Stay in touch with your freelancer throughout the project to ensure quality deliverables.</p>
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

.size-40 {
    width: 40px;
    height: 40px;
}

.size-60 {
    width: 60px;
    height: 60px;
}

.rounded-6 {
    border-radius: 6px;
}

.bg-green-1 { background-color: #05a34a; }
.bg-yellow-1 { background-color: #f59e0b; }
.bg-blue-1 { background-color: #3b82f6; }
.bg-orange-1 { background-color: #f97316; }

.border-bottom-light {
    border-bottom: 1px solid #f0f0f0;
}

.flex-1 {
    flex: 1;
}

.flex-shrink-0 {
    flex-shrink: 0;
}
</style>
@endpush
