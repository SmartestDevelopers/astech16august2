@extends('layouts.dashboard')

@section('title', 'Mentor Dashboard')
@section('page-title', 'Mentor Dashboard')
@section('user-name', $mentor['name'] ?? 'Mentor')

@section('sidebar-menu')
    <div class="nav-item">
        <a href="{{ route('mentor.dashboard') }}" class="nav-link active">
            <i class="fas fa-tachometer-alt"></i>
            Dashboard
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('mentor.courses') }}" class="nav-link">
            <i class="fas fa-book"></i>
            My Courses
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('mentor.courses.create') }}" class="nav-link">
            <i class="fas fa-plus"></i>
            Create Course
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('mentor.students') }}" class="nav-link">
            <i class="fas fa-users"></i>
            My Students
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('mentor.profile') }}" class="nav-link">
            <i class="fas fa-user"></i>
            Profile
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('mentor.earnings') }}" class="nav-link">
            <i class="fas fa-dollar-sign"></i>
            Earnings
        </a>
    </div>
@endsection

@section('user-menu')
    <li><a class="dropdown-item" href="{{ route('mentor.profile') }}"><i class="fas fa-user me-2"></i>Profile</a></li>
    <li><a class="dropdown-item" href="{{ route('mentor.courses') }}"><i class="fas fa-book me-2"></i>My Courses</a></li>
    <li><a class="dropdown-item" href="{{ route('mentor.earnings') }}"><i class="fas fa-chart-line me-2"></i>Earnings</a></li>
    <li><hr class="dropdown-divider"></li>
    <li>
        <form action="{{ route('mentor.logout') }}" method="POST" class="d-inline">
            @csrf
            <button class="dropdown-item text-danger" type="submit">
                <i class="fas fa-sign-out-alt me-2"></i>Logout
            </button>
        </form>
    </li>
@endsection

@section('content')
<div class="row g-4">
    <!-- Stats Cards -->
    <div class="col-xl-3 col-lg-6 col-md-6">
        <div class="stats-card bg-primary-gradient">
            <div class="stats-card-content">
                <div class="stats-number">{{ $totalCourses }}</div>
                <div class="stats-label">Total Courses</div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6">
        <div class="stats-card bg-success-gradient">
            <div class="stats-card-content">
                <div class="stats-number">{{ $totalStudents }}</div>
                <div class="stats-label">Total Students</div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6">
        <div class="stats-card bg-warning-gradient">
            <div class="stats-card-content">
                <div class="stats-number">${{ number_format($courses->sum('price') * 0.8, 0) }}</div>
                <div class="stats-label">Potential Earnings</div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6">
        <div class="stats-card bg-danger-gradient">
            <div class="stats-card-content">
                <div class="stats-number">{{ $courses->where('is_active', true)->count() }}</div>
                <div class="stats-label">Active Courses</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-3">
    <!-- My Courses -->
    <div class="col-lg-8">
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="card-title mb-0">
                    <i class="fas fa-book me-2 text-primary"></i>
                    My Courses
                </h5>
                <div>
                    <a href="{{ route('mentor.courses.create') }}" class="btn btn-primary btn-sm me-2">
                        <i class="fas fa-plus me-1"></i>Create Course
                    </a>
                    <a href="{{ route('mentor.courses') }}" class="btn btn-outline-primary btn-sm">
                        View All
                    </a>
                </div>
            </div>
            
            @if($courses->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                    <h6 class="text-muted">No courses created yet</h6>
                    <p class="text-muted mb-3">Start sharing your knowledge by creating your first course</p>
                    <a href="{{ route('mentor.courses.create') }}" class="btn btn-primary">Create First Course</a>
                </div>
            @else
                <div class="row g-3">
                    @foreach($courses as $course)
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100">
                                <img src="{{ $course->image_url }}" class="card-img-top" alt="{{ $course->title }}" style="height: 150px; object-fit: cover;">
                                <div class="card-body">
                                    <h6 class="card-title">{{ Str::limit($course->title, 50) }}</h6>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-{{ $course->is_active ? 'success' : 'warning' }}">
                                            {{ $course->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                        <span class="text-muted small">${{ $course->price }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">{{ $course->students_count ?? 0 }} Students</small>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('mentor.courses.edit', $course) }}" class="btn btn-outline-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('mentor.courses.students', $course) }}" class="btn btn-outline-success">
                                                <i class="fas fa-users"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
    
    <!-- Recent Activity & Quick Actions -->
    <div class="col-lg-4">
        <!-- Quick Actions -->
        <div class="dashboard-card mb-4">
            <h5 class="card-title mb-3">
                <i class="fas fa-bolt me-2 text-warning"></i>
                Quick Actions
            </h5>
            <div class="d-grid gap-2">
                <a href="{{ route('mentor.courses.create') }}" class="btn btn-outline-primary">
                    <i class="fas fa-plus me-2"></i>Create New Course
                </a>
                <a href="{{ route('mentor.profile') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-user me-2"></i>Update Profile
                </a>
                <a href="{{ route('mentor.earnings') }}" class="btn btn-outline-success">
                    <i class="fas fa-chart-line me-2"></i>View Earnings
                </a>
            </div>
        </div>
        
        <!-- Recent Enrollments -->
        <div class="dashboard-card">
            <h5 class="card-title mb-3">
                <i class="fas fa-user-plus me-2 text-info"></i>
                Recent Enrollments
            </h5>
            @if($recentEnrollments->isEmpty())
                <div class="text-center py-3">
                    <i class="fas fa-users fa-2x text-muted mb-2"></i>
                    <p class="text-muted small mb-0">No recent enrollments</p>
                </div>
            @else
                @foreach($recentEnrollments as $enrollment)
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" 
                             style="width: 40px; height: 40px;">
                            <i class="fas fa-user text-white"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 fs-6">{{ $enrollment->name }}</h6>
                            <small class="text-muted">enrolled in "{{ Str::limit($enrollment->title, 25) }}"</small>
                            <div class="text-muted small">{{ $enrollment->enrolled_at->diffForHumans() }}</div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>

<!-- Course Performance Chart -->
<div class="row mt-4">
    <div class="col-12">
        <div class="dashboard-card">
            <h5 class="card-title mb-4">
                <i class="fas fa-chart-bar me-2 text-primary"></i>
                Course Performance Overview
            </h5>
            <canvas id="coursePerformanceChart" height="100"></canvas>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Course Performance Chart
    const ctx = document.getElementById('coursePerformanceChart').getContext('2d');
    const courses = @json($courses->take(5)->pluck('title'));
    const studentCounts = @json($courses->take(5)->pluck('total_students'));
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: courses.map(title => title.length > 20 ? title.substring(0, 20) + '...' : title),
            datasets: [{
                label: 'Students Enrolled',
                data: studentCounts,
                backgroundColor: [
                    'rgba(79, 70, 229, 0.8)',
                    'rgba(16, 185, 129, 0.8)',
                    'rgba(245, 158, 11, 0.8)',
                    'rgba(239, 68, 68, 0.8)',
                    'rgba(99, 102, 241, 0.8)'
                ],
                borderColor: [
                    'rgba(79, 70, 229, 1)',
                    'rgba(16, 185, 129, 1)',
                    'rgba(245, 158, 11, 1)',
                    'rgba(239, 68, 68, 1)',
                    'rgba(99, 102, 241, 1)'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
});
</script>
@endpush
