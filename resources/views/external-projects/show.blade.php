@extends('layouts.front')

@section('title', $externalProject->title . ' - External Project')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Main Project Details -->
        <div class="col-lg-8 col-md-7 mb-4">
            <!-- Back Button -->
            <div class="mb-3">
                <a href="{{ route('external-projects.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Projects
                </a>
            </div>

            <!-- Project Header -->
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h1 class="h3 mb-2">{{ $externalProject->title }}</h1>
                            <div class="d-flex flex-wrap gap-2 align-items-center">
                                <span class="badge bg-primary">{{ $externalProject->platform_display }}</span>
                                @if($externalProject->is_featured)
                                    <span class="badge bg-warning text-dark">Featured</span>
                                @endif
                                @if($externalProject->isNew())
                                    <span class="badge bg-success">New</span>
                                @endif
                                <span class="badge bg-info">{{ $externalProject->experience_level_display }}</span>
                                <span class="badge bg-secondary">{{ $externalProject->country }}</span>
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="h4 text-success mb-0">{{ $externalProject->budget_display }}</div>
                            <small class="text-muted">{{ ucfirst($externalProject->budget_type) }} project</small>
                        </div>
                    </div>

                    <!-- Project Meta Info -->
                    <div class="row text-muted mb-4">
                        <div class="col-md-3">
                            <i class="fas fa-calendar-alt me-2"></i>
                            <strong>Posted:</strong><br>
                            {{ $externalProject->time_ago }}
                        </div>
                        <div class="col-md-3">
                            <i class="fas fa-clock me-2"></i>
                            <strong>Duration:</strong><br>
                            {{ $externalProject->duration ?: 'Not specified' }}
                        </div>
                        <div class="col-md-3">
                            <i class="fas fa-users me-2"></i>
                            <strong>Proposals:</strong><br>
                            {{ $externalProject->proposals_count }} submitted
                        </div>
                        <div class="col-md-3">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            <strong>Client Location:</strong><br>
                            {{ $externalProject->client_location ?: $externalProject->country }}
                        </div>
                    </div>

                    <!-- Apply Button -->
                    <div class="d-grid d-md-block mb-4">
                        @auth
                            <a href="{{ route('external-projects.apply', $externalProject) }}" class="btn btn-primary btn-lg me-2" target="_blank">
                                <i class="fas fa-external-link-alt me-2"></i>Apply on {{ $externalProject->platform_display }}
                            </a>
                            <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#favoriteModal">
                                <i class="fas fa-heart me-2"></i>Add to Favorites
                            </button>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-sign-in-alt me-2"></i>Login to Apply
                            </a>
                        @endauth
                    </div>
                </div>
            </div>

            <!-- Project Description -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-file-alt me-2"></i>Project Description
                    </h5>
                </div>
                <div class="card-body">
                    <div class="project-description">
                        {!! nl2br(e($externalProject->description)) !!}
                    </div>
                </div>
            </div>

            <!-- Skills Required -->
            @if($externalProject->skills)
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-tools me-2"></i>Skills Required
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="skills-container">
                            @foreach($externalProject->skills as $skill)
                                <span class="badge bg-light text-dark me-2 mb-2 skill-badge">{{ $skill }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Category & Additional Details -->
            @if($externalProject->category)
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-tag me-2"></i>Project Category
                        </h5>
                    </div>
                    <div class="card-body">
                        <span class="badge bg-primary fs-6">{{ ucwords(str_replace('-', ' ', $externalProject->category)) }}</span>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4 col-md-5">
            <!-- Action Panel -->
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    @auth
                        <div class="d-grid gap-2">
                            <a href="{{ route('external-projects.apply', $externalProject) }}" 
                               class="btn btn-primary btn-lg" target="_blank">
                                <i class="fas fa-external-link-alt me-2"></i>
                                Apply on {{ $externalProject->platform_display }}
                            </a>
                            
                            <button type="button" class="btn btn-outline-warning" 
                                    data-bs-toggle="modal" data-bs-target="#favoriteModal">
                                <i class="fas fa-heart me-2"></i>Add to Favorites
                            </button>
                            
                            <button type="button" class="btn btn-outline-danger" 
                                    data-bs-toggle="modal" data-bs-target="#reportModal">
                                <i class="fas fa-flag me-2"></i>Report Issue
                            </button>
                        </div>
                    @else
                        <div class="text-center">
                            <p class="text-muted mb-3">Please log in to apply for this project</p>
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-sign-in-alt me-2"></i>Login
                            </a>
                        </div>
                    @endauth
                </div>
            </div>

            <!-- Project Stats -->
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-pie me-2"></i>Project Statistics
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Budget Type:</span>
                        <strong>{{ ucfirst($externalProject->budget_type) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Proposals:</span>
                        <strong>{{ $externalProject->proposals_count }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Experience Level:</span>
                        <strong>{{ $externalProject->experience_level_display }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Last Updated:</span>
                        <strong>{{ $externalProject->last_checked_at ? $externalProject->last_checked_at->diffForHumans() : 'Unknown' }}</strong>
                    </div>
                </div>
            </div>

            <!-- Warning Notice -->
            <div class="alert alert-info mt-4">
                <i class="fas fa-info-circle me-2"></i>
                <strong>External Project Notice:</strong><br>
                This project is hosted on {{ $externalProject->platform_display }}. You will be redirected to their platform to apply.
            </div>

            <!-- Related Projects -->
            @if($relatedProjects->count() > 0)
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="fas fa-link me-2"></i>Related Projects
                        </h6>
                    </div>
                    <div class="card-body">
                        @foreach($relatedProjects->take(3) as $related)
                            <div class="border-bottom pb-2 mb-2 {{ !$loop->last ? '' : 'border-0 mb-0 pb-0' }}">
                                <h6 class="mb-1">
                                    <a href="{{ route('external-projects.show', $related) }}" class="text-decoration-none">
                                        {{ Str::limit($related->title, 40) }}
                                    </a>
                                </h6>
                                <small class="text-muted">
                                    {{ $related->budget_display }} • {{ $related->platform_display }}
                                </small>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@auth
<!-- Favorite Modal -->
<div class="modal fade" id="favoriteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add to Favorites</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>This project will be added to your favorites list for quick access later.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmFavorite">Add to Favorites</button>
            </div>
        </div>
    </div>
</div>

<!-- Report Modal -->
<div class="modal fade" id="reportModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="reportForm">
                <div class="modal-header">
                    <h5 class="modal-title">Report Issue</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="reason" class="form-label">Reason for Report</label>
                        <select class="form-control" id="reason" name="reason" required>
                            <option value="">Select a reason</option>
                            <option value="spam">Spam or fake project</option>
                            <option value="inappropriate">Inappropriate content</option>
                            <option value="closed">Project is already closed</option>
                            <option value="duplicate">Duplicate project</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Additional Details (Optional)</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Provide more details about the issue..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Submit Report</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endauth

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    @auth
    // Favorite functionality
    const favoriteBtn = document.getElementById('confirmFavorite');
    if (favoriteBtn) {
        favoriteBtn.addEventListener('click', function() {
            fetch('{{ route("external-projects.favorite", $externalProject) }}', {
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
                    bootstrap.Modal.getInstance(document.getElementById('favoriteModal')).hide();
                } else {
                    alert('Error: ' + data.error);
                }
            })
            .catch(error => {
                alert('Error adding to favorites: ' + error.message);
            });
        });
    }

    // Report functionality
    const reportForm = document.getElementById('reportForm');
    if (reportForm) {
        reportForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(reportForm);
            const data = {
                reason: formData.get('reason'),
                description: formData.get('description')
            };

            fetch('{{ route("external-projects.report", $externalProject) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    bootstrap.Modal.getInstance(document.getElementById('reportModal')).hide();
                    reportForm.reset();
                } else {
                    alert('Error: ' + data.error);
                }
            })
            .catch(error => {
                alert('Error reporting project: ' + error.message);
            });
        });
    }
    @endauth
});
</script>
@endpush

@push('styles')
<style>
.project-description {
    line-height: 1.6;
    font-size: 1.1em;
}

.skill-badge {
    font-size: 0.9em;
    padding: 0.5em 0.75em;
}

.skills-container {
    line-height: 2.5;
}

.card {
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    border: 1px solid #e9ecef;
}

.card-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid #e9ecef;
}

@media (max-width: 768px) {
    .sticky-top {
        position: static !important;
    }
}
</style>
@endpush
@endsection
