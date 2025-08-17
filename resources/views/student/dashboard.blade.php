@extends('layouts.dashboard')

@section('title', 'Student Dashboard')
@section('page-title', 'Student Dashboard')
@section('user-name', $student['name'] ?? 'Student')

@section('sidebar-menu')
    <div class="nav-item">
        <a href="{{ route('student.dashboard') }}" class="nav-link active">
            <i class="fas fa-tachometer-alt"></i>
            Dashboard
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('student.courses') }}" class="nav-link">
            <i class="fas fa-book"></i>
            My Courses
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('courses') }}" class="nav-link">
            <i class="fas fa-search"></i>
            Browse Courses
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('student.profile') }}" class="nav-link">
            <i class="fas fa-user"></i>
            Profile
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('cart.index') }}" class="nav-link">
            <i class="fas fa-shopping-cart"></i>
            Cart <span class="badge bg-primary ms-1" id="cart-count">0</span>
        </a>
    </div>
@endsection

@section('user-menu')
    <li><a class="dropdown-item" href="{{ route('student.profile') }}"><i class="fas fa-user me-2"></i>Profile</a></li>
    <li><a class="dropdown-item" href="{{ route('student.courses') }}"><i class="fas fa-book me-2"></i>My Courses</a></li>
    <li><hr class="dropdown-divider"></li>
    <li>
        <form action="{{ route('student.logout') }}" method="POST" class="d-inline">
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
                <div class="stats-number">{{ $enrolledCourses->count() }}</div>
                <div class="stats-label">Enrolled Courses</div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6">
        <div class="stats-card bg-success-gradient">
            <div class="stats-card-content">
                <div class="stats-number">{{ $enrolledCourses->where('pivot.status', 'completed')->count() }}</div>
                <div class="stats-label">Completed Courses</div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6">
        <div class="stats-card bg-warning-gradient">
            <div class="stats-card-content">
                <div class="stats-number">{{ $enrolledCourses->where('pivot.status', 'active')->count() }}</div>
                <div class="stats-label">Active Courses</div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6">
        <div class="stats-card bg-danger-gradient">
            <div class="stats-card-content">
                <div class="stats-number">{{ round($enrolledCourses->avg('pivot.progress') ?? 0) }}%</div>
                <div class="stats-label">Average Progress</div>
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
                    My Enrolled Courses
                </h5>
                <a href="{{ route('student.courses') }}" class="btn btn-outline-primary btn-sm">
                    View All
                </a>
            </div>
            
            @if($enrolledCourses->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                    <h6 class="text-muted">No courses enrolled yet</h6>
                    <p class="text-muted mb-3">Start learning by enrolling in our amazing courses</p>
                    <a href="{{ route('courses') }}" class="btn btn-primary">Browse Courses</a>
                </div>
            @else
                <div class="row g-3">
                    @foreach($enrolledCourses->take(4) as $course)
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100">
                                <img src="{{ $course->image_url }}" class="card-img-top" alt="{{ $course->title }}" style="height: 150px; object-fit: cover;">
                                <div class="card-body">
                                    <h6 class="card-title">{{ Str::limit($course->title, 50) }}</h6>
                                    <div class="progress mb-2" style="height: 6px;">
                                        <div class="progress-bar" role="progressbar" 
                                             style="width: {{ $course->pivot->progress }}%"
                                             aria-valuenow="{{ $course->pivot->progress }}"
                                             aria-valuemin="0" aria-valuemax="100">
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">{{ $course->pivot->progress }}% Complete</small>
                                        <span class="badge bg-{{ $course->pivot->status === 'completed' ? 'success' : ($course->pivot->status === 'active' ? 'primary' : 'warning') }}">
                                            {{ ucfirst($course->pivot->status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
    
    <!-- Quick Actions & Latest Courses -->
    <div class="col-lg-4">
        <!-- Quick Actions -->
        <div class="dashboard-card mb-4">
            <h5 class="card-title mb-3">
                <i class="fas fa-bolt me-2 text-warning"></i>
                Quick Actions
            </h5>
            <div class="d-grid gap-2">
                <a href="{{ route('courses') }}" class="btn btn-outline-primary">
                    <i class="fas fa-search me-2"></i>Browse Courses
                </a>
                <a href="{{ route('student.profile') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-user me-2"></i>Update Profile
                </a>
                <a href="{{ route('cart.index') }}" class="btn btn-outline-success">
                    <i class="fas fa-shopping-cart me-2"></i>View Cart
                </a>
            </div>
        </div>
        
        <!-- Latest Courses -->
        <div class="dashboard-card">
            <h5 class="card-title mb-3">
                <i class="fas fa-fire me-2 text-danger"></i>
                Latest Courses
            </h5>
            @foreach($recentCourses->take(3) as $course)
                <div class="d-flex align-items-center mb-3">
                    <img src="{{ $course->image_url }}" alt="{{ $course->title }}" 
                         class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                    <div class="flex-grow-1">
                        <h6 class="mb-1 fs-6">{{ Str::limit($course->title, 30) }}</h6>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">${{ $course->final_price }}</small>
                            <button class="btn btn-sm btn-primary add-to-cart" 
                                    data-item-type="course" data-item-id="{{ $course->id }}">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add to cart functionality
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const itemType = this.dataset.itemType;
            const itemId = this.dataset.itemId;
            
            fetch('{{ route("cart.add") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    item_type: itemType,
                    item_id: itemId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update cart count
                    document.getElementById('cart-count').textContent = data.cart_count;
                    
                    // Show success message
                    const alert = document.createElement('div');
                    alert.className = 'alert alert-success alert-dismissible fade show position-fixed';
                    alert.style.top = '20px';
                    alert.style.right = '20px';
                    alert.style.zIndex = '9999';
                    alert.innerHTML = `
                        <i class="fas fa-check-circle me-2"></i>
                        ${data.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    `;
                    document.body.appendChild(alert);
                    
                    // Auto-remove after 3 seconds
                    setTimeout(() => {
                        if (alert && alert.parentNode) {
                            alert.parentNode.removeChild(alert);
                        }
                    }, 3000);
                } else {
                    alert('Error: ' + data.message);
                }
            });
        });
    });
    
    // Load initial cart count
    fetch('{{ route("cart.count") }}')
        .then(response => response.json())
        .then(data => {
            document.getElementById('cart-count').textContent = data.count || 0;
        });
});
</script>
@endpush
