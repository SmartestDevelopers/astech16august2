@extends('layouts.front')

@section('title', 'External Projects - Find Freelance Opportunities')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Filters Sidebar -->
        <div class="col-lg-3 col-md-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-filter me-2"></i>Filter Projects
                    </h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('external-projects.index') }}" id="filterForm">
                        <!-- Search -->
                        <div class="mb-3">
                            <label for="search" class="form-label">Search</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="{{ request('search') }}" placeholder="Keywords, skills...">
                        </div>

                        <!-- Country Filter -->
                        <div class="mb-3">
                            <label for="country" class="form-label">Country</label>
                            <select class="form-control" id="country" name="country">
                                <option value="">All Countries</option>
                                @foreach($countries as $countryCode)
                                    <option value="{{ $countryCode }}" {{ request('country') == $countryCode ? 'selected' : '' }}>
                                        {{ $countryCode }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Platform Filter -->
                        <div class="mb-3">
                            <label for="platform" class="form-label">Platform</label>
                            <select class="form-control" id="platform" name="platform">
                                <option value="">All Platforms</option>
                                @foreach($platforms as $platformCode => $platformName)
                                    <option value="{{ $platformCode }}" {{ request('platform') == $platformCode ? 'selected' : '' }}>
                                        {{ $platformName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Category Filter -->
                        <div class="mb-3">
                            <label for="category" class="form-label">Category</label>
                            <select class="form-control" id="category" name="category">
                                <option value="">All Categories</option>
                                @foreach($categories as $categoryCode)
                                    <option value="{{ $categoryCode }}" {{ request('category') == $categoryCode ? 'selected' : '' }}>
                                        {{ ucwords(str_replace('-', ' ', $categoryCode)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Experience Level -->
                        <div class="mb-3">
                            <label for="experience_level" class="form-label">Experience Level</label>
                            <select class="form-control" id="experience_level" name="experience_level">
                                <option value="">All Levels</option>
                                @foreach($experienceLevels as $levelCode => $levelName)
                                    <option value="{{ $levelCode }}" {{ request('experience_level') == $levelCode ? 'selected' : '' }}>
                                        {{ $levelName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Budget Range -->
                        <div class="mb-3">
                            <label class="form-label">Budget Range ($)</label>
                            <div class="row">
                                <div class="col-6">
                                    <input type="number" class="form-control" name="budget_min" 
                                           value="{{ request('budget_min') }}" placeholder="Min">
                                </div>
                                <div class="col-6">
                                    <input type="number" class="form-control" name="budget_max" 
                                           value="{{ request('budget_max') }}" placeholder="Max">
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i>Apply Filters
                            </button>
                            <a href="{{ route('external-projects.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>Clear All
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Statistics Card -->
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-bar me-2"></i>Statistics
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Projects:</span>
                        <strong>{{ $stats['total_projects'] }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Today's Projects:</span>
                        <strong>{{ $stats['today_projects'] }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Featured:</span>
                        <strong>{{ $stats['featured_projects'] }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Projects List -->
        <div class="col-lg-9 col-md-8">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-1">External Freelance Projects</h2>
                    <p class="text-muted mb-0">
                        {{ $projects->total() }} projects found
                        @if(request()->hasAny(['search', 'country', 'platform', 'category', 'experience_level', 'budget_min', 'budget_max']))
                            with current filters
                        @endif
                    </p>
                </div>
                @auth
                    @if(Auth::user()->role == 'admin')
                        <button type="button" class="btn btn-success" id="refreshProjects">
                            <i class="fas fa-sync-alt me-2"></i>Refresh Projects
                        </button>
                    @endif
                @endauth
            </div>

            <!-- Projects List -->
            @if($projects->count() > 0)
                <div class="row">
                    @foreach($projects as $project)
                        <div class="col-12 mb-4">
                            <div class="card h-100 project-card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="d-flex align-items-start mb-2">
                                                <h5 class="card-title mb-0 me-3">
                                                    <a href="{{ route('external-projects.show', $project) }}" class="text-decoration-none">
                                                        {{ $project->title }}
                                                    </a>
                                                </h5>
                                                @if($project->is_featured)
                                                    <span class="badge bg-warning text-dark">Featured</span>
                                                @endif
                                                @if($project->isNew())
                                                    <span class="badge bg-success">New</span>
                                                @endif
                                            </div>
                                            
                                            <p class="card-text text-muted mb-3">
                                                {{ Str::limit($project->description, 200) }}
                                            </p>

                                            <!-- Skills -->
                                            @if($project->skills)
                                                <div class="mb-3">
                                                    @foreach(array_slice($project->skills, 0, 5) as $skill)
                                                        <span class="badge bg-light text-dark me-1">{{ $skill }}</span>
                                                    @endforeach
                                                    @if(count($project->skills) > 5)
                                                        <span class="badge bg-secondary">+{{ count($project->skills) - 5 }} more</span>
                                                    @endif
                                                </div>
                                            @endif

                                            <!-- Project Details -->
                                            <div class="row text-muted small">
                                                <div class="col-md-6">
                                                    <i class="fas fa-globe me-1"></i>{{ $project->country }}
                                                </div>
                                                <div class="col-md-6">
                                                    <i class="fas fa-clock me-1"></i>{{ $project->time_ago }}
                                                </div>
                                                <div class="col-md-6">
                                                    <i class="fas fa-layer-group me-1"></i>{{ $project->platform_display }}
                                                </div>
                                                <div class="col-md-6">
                                                    <i class="fas fa-user me-1"></i>{{ $project->experience_level_display }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4 text-md-end">
                                            <div class="mb-2">
                                                <strong class="h5 text-success">{{ $project->budget_display }}</strong>
                                                <br>
                                                <small class="text-muted">{{ ucfirst($project->budget_type) }} project</small>
                                            </div>

                                            @if($project->proposals_count > 0)
                                                <p class="text-muted small mb-2">
                                                    <i class="fas fa-users me-1"></i>{{ $project->proposals_count }} proposals
                                                </p>
                                            @endif

                                            <div class="d-grid">
                                                <a href="{{ route('external-projects.show', $project) }}" class="btn btn-outline-primary mb-2">
                                                    <i class="fas fa-eye me-2"></i>View Details
                                                </a>
                                                @auth
                                                    <a href="{{ route('external-projects.apply', $project) }}" class="btn btn-primary" target="_blank">
                                                        <i class="fas fa-external-link-alt me-2"></i>Apply on {{ $project->platform_display }}
                                                    </a>
                                                @else
                                                    <a href="{{ route('login') }}" class="btn btn-primary">
                                                        <i class="fas fa-sign-in-alt me-2"></i>Login to Apply
                                                    </a>
                                                @endauth
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $projects->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <h4>No projects found</h4>
                    <p class="text-muted">Try adjusting your search criteria or check back later for new projects.</p>
                    <a href="{{ route('external-projects.index') }}" class="btn btn-primary">View All Projects</a>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-submit form on filter change
    const filterForm = document.getElementById('filterForm');
    const filterInputs = filterForm.querySelectorAll('select, input');
    
    filterInputs.forEach(input => {
        input.addEventListener('change', function() {
            if (input.name !== 'search') {
                filterForm.submit();
            }
        });
    });

    // Search with debounce
    const searchInput = document.getElementById('search');
    let searchTimeout;
    
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            filterForm.submit();
        }, 500);
    });

    // Refresh projects (admin only)
    const refreshBtn = document.getElementById('refreshProjects');
    if (refreshBtn) {
        refreshBtn.addEventListener('click', function() {
            this.disabled = true;
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Refreshing...';
            
            fetch('{{ route("external-projects.refresh") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert('Error: ' + data.error);
                }
            })
            .catch(error => {
                alert('Error refreshing projects: ' + error.message);
            })
            .finally(() => {
                this.disabled = false;
                this.innerHTML = '<i class="fas fa-sync-alt me-2"></i>Refresh Projects';
            });
        });
    }
});
</script>
@endpush

@push('styles')
<style>
.project-card {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}

.project-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.badge {
    font-size: 0.75em;
}

.form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
}
</style>
@endpush
@endsection
