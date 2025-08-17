@extends('layouts.freelancer')

@section('title', 'My Projects - AS-Tech Community')

@section('dashboard_content')
<div class="dashboard__content">
    <div class="row y-gap-30">
        <div class="col-12">
            <h1 class="text-30 lh-12 fw-700">My Projects</h1>
            <p class="text-15 text-light-1">Manage your applications and active projects</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row y-gap-30 pt-30">
        <div class="col-lg-3 col-md-6">
            <div class="dashboardCard">
                <div class="dashboardCard__content">
                    <h4 class="dashboardCard__title text-17 fw-500">Applied Projects</h4>
                    <div class="dashboardCard__number text-30 lh-13 fw-700">{{ $stats['applied_projects'] }}</div>
                </div>
                <div class="dashboardCard__icon bg-purple-1">
                    <i class="icon-send text-24 text-white"></i>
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
                    <i class="icon-clock text-24 text-white"></i>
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

    <!-- Quick Actions -->
    <div class="row pt-30">
        <div class="col-12">
            <div class="d-flex x-gap-15 y-gap-10">
                <a href="{{ route('freelancer.projects.browse') }}" class="button -md -purple-1 text-white">
                    <i class="icon-search mr-10"></i>
                    Browse Projects
                </a>
            </div>
        </div>
    </div>

    <!-- Assigned Projects -->
    @if($assignedProjects->count() > 0)
    <div class="row y-gap-30 pt-50">
        <div class="col-12">
            <div class="rounded-16 bg-white -dark-bg-dark-1 shadow-4">
                <div class="d-flex items-center py-20 px-30 border-bottom-light">
                    <h2 class="text-17 lh-1 fw-500">Assigned Projects</h2>
                </div>
                <div class="py-30 px-30">
                    <div class="y-gap-20">
                        @foreach($assignedProjects as $project)
                            <div class="border-bottom-light pb-20 mb-20">
                                <div class="row y-gap-15">
                                    <div class="col-lg-8">
                                        <h5 class="text-18 fw-500 mb-10">{{ $project->title }}</h5>
                                        <div class="d-flex x-gap-15 y-gap-5 mb-10">
                                            <span class="px-10 py-2 bg-light-7 rounded-6 text-13 fw-500">
                                                {{ $project->category }}
                                            </span>
                                            <span class="px-10 py-2 {{ $project->status_badge_class }} rounded-6 text-13 fw-500">
                                                {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                                            </span>
                                        </div>
                                        <p class="text-15 text-light-1">{{ Str::limit($project->description, 150) }}</p>
                                        <div class="text-13 text-light-1 mt-10">
                                            <i class="icon-person mr-5"></i>
                                            Client: {{ $project->client->name }}
                                            @if($project->deadline)
                                                <i class="icon-calendar ml-15 mr-5"></i>
                                                Deadline: {{ $project->deadline->format('M d, Y') }}
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-lg-4 text-lg-right">
                                        <div class="text-20 fw-600 text-purple-1 mb-10">{{ $project->budget_range }}</div>
                                        <div class="text-13 text-light-1 mb-15">
                                            Assigned {{ $project->assigned_at->diffForHumans() }}
                                        </div>
                                        <div class="d-flex x-gap-10 justify-lg-end">
                                            <a href="{{ route('freelancer.projects.workspace', $project->id) }}" class="button -sm -outline-purple-1 text-purple-1">
                                                Workspace
                                            </a>
                                            @if($project->status == 'in_progress')
                                                <form action="{{ route('freelancer.projects.complete', $project->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="button -sm -green-1 text-white" onclick="return confirm('Are you sure you want to mark this project as completed?')">
                                                        Mark Complete
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Project Progress -->
                                @if($project->milestones->count() > 0)
                                    <div class="mt-20 pt-20 border-top-light">
                                        <h6 class="text-16 fw-500 mb-15">Project Progress</h6>
                                        <div class="d-flex x-gap-15 items-center">
                                            @php
                                                $totalMilestones = $project->milestones->count();
                                                $completedMilestones = $project->milestones->where('status', 'completed')->count();
                                                $progressPercentage = $totalMilestones > 0 ? ($completedMilestones / $totalMilestones) * 100 : 0;
                                            @endphp
                                            <div class="progress flex-1" style="height: 8px;">
                                                <div class="progress-bar bg-purple-1" style="width: {{ $progressPercentage }}%"></div>
                                            </div>
                                            <span class="text-14 fw-500">{{ number_format($progressPercentage, 0) }}% Complete</span>
                                        </div>
                                        <div class="text-13 text-light-1 mt-5">
                                            {{ $completedMilestones }}/{{ $totalMilestones }} milestones completed
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Applied Projects -->
    <div class="row y-gap-30 pt-50">
        <div class="col-12">
            <div class="rounded-16 bg-white -dark-bg-dark-1 shadow-4">
                <div class="d-flex items-center py-20 px-30 border-bottom-light">
                    <h2 class="text-17 lh-1 fw-500">Project Applications</h2>
                    <a href="{{ route('freelancer.projects.browse') }}" class="text-purple-1 ml-auto">Browse More Projects</a>
                </div>
                <div class="py-30 px-30">
                    @if($appliedProjects->count() > 0)
                        <div class="y-gap-20">
                            @foreach($appliedProjects as $application)
                                <div class="d-flex items-center justify-between border-bottom-light pb-15">
                                    <div class="flex-1">
                                        <h5 class="text-16 fw-500 mb-5">
                                            <a href="{{ route('freelancer.projects.show', $application->project->id) }}" class="text-dark-1">
                                                {{ $application->project->title }}
                                            </a>
                                        </h5>
                                        <div class="d-flex x-gap-15 y-gap-5 mb-5">
                                            <span class="px-10 py-2 bg-light-7 rounded-6 text-13 fw-500">
                                                {{ $application->project->category }}
                                            </span>
                                            <span class="px-10 py-2 {{ $application->status_badge_class }} rounded-6 text-13 fw-500">
                                                {{ ucfirst($application->status) }}
                                            </span>
                                            @if($application->project->status !== 'open')
                                                <span class="px-10 py-2 bg-gray-100 text-gray-800 rounded-6 text-13 fw-500">
                                                    Project {{ ucfirst($application->project->status) }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-13 text-light-1">
                                            Applied {{ $application->created_at->diffForHumans() }} • 
                                            Budget: ${{ number_format($application->proposed_budget, 2) }} • 
                                            Duration: {{ $application->proposed_duration }}
                                        </div>
                                        @if($application->status === 'accepted')
                                            <div class="text-13 text-green-1 mt-5">
                                                <i class="icon-check mr-5"></i>
                                                Congratulations! Your application was accepted.
                                            </div>
                                        @elseif($application->status === 'rejected')
                                            <div class="text-13 text-red-1 mt-5">
                                                <i class="icon-close mr-5"></i>
                                                Application was not selected for this project.
                                            </div>
                                        @endif
                                    </div>
                                    <div class="text-right">
                                        <div class="text-16 fw-500">{{ $application->project->budget_range }}</div>
                                        <div class="text-13 text-light-1">{{ $application->project->applications->count() }} proposals</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-40">
                            <i class="icon-send text-40 text-light-1 mb-15"></i>
                            <h3 class="text-20 fw-500 mb-10">No Applications Yet</h3>
                            <p class="text-15 text-light-1 mb-30">Start browsing projects and submit your first application to get started!</p>
                            <a href="{{ route('freelancer.projects.browse') }}" class="button -md -purple-1 text-white">
                                Browse Projects
                            </a>
                        </div>
                    @endif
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

.rounded-6 {
    border-radius: 6px;
}

.bg-green-1 { background-color: #05a34a; }
.bg-yellow-1 { background-color: #f59e0b; }
.bg-blue-1 { background-color: #3b82f6; }

.border-bottom-light {
    border-bottom: 1px solid #f0f0f0;
}

.border-top-light {
    border-top: 1px solid #f0f0f0;
}

.flex-1 {
    flex: 1;
}
</style>
@endpush
