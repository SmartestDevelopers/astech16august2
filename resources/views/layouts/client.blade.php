@extends('layouts.front')

@section('content')
<div class="layout-pt-md layout-pb-lg">
    <div class="container">
        <div class="row y-gap-50">
            <!-- Sidebar -->
            <div class="col-lg-3">
                <div class="sidebar -dashboard">
                    <div class="sidebar__item">
                        <div class="d-flex items-center text-17 lh-1 fw-500">
                            <div class="mr-10">
                                <div class="size-40 rounded-full bg-purple-1 d-flex items-center justify-center">
                                    <div class="text-white text-16 fw-500">
                                        {{ strtoupper(substr(session('client_user')->name, 0, 1)) }}
                                    </div>
                                </div>
                            </div>
                            <div>{{ session('client_user')->name }}</div>
                        </div>
                    </div>

                    <div class="sidebar__item -is-active">
                        <a href="{{ route('client.dashboard') }}" class="d-flex items-center text-17 lh-1 fw-500 {{ request()->routeIs('client.dashboard') ? 'text-purple-1' : '' }}">
                            <i class="text-20 icon-discovery mr-15"></i>
                            Dashboard
                        </a>
                    </div>

                    <div class="sidebar__item">
                        <a href="{{ route('client.projects') }}" class="d-flex items-center text-17 lh-1 fw-500 {{ request()->routeIs('client.projects*') ? 'text-purple-1' : '' }}">
                            <i class="text-20 icon-book-open mr-15"></i>
                            My Projects
                        </a>
                    </div>

                    <div class="sidebar__item">
                        <a href="{{ route('client.projects.create') }}" class="d-flex items-center text-17 lh-1 fw-500 {{ request()->routeIs('client.projects.create') ? 'text-purple-1' : '' }}">
                            <i class="text-20 icon-plus mr-15"></i>
                            Post New Project
                        </a>
                    </div>

                    <div class="sidebar__item">
                        <a href="{{ route('client.profile') }}" class="d-flex items-center text-17 lh-1 fw-500 {{ request()->routeIs('client.profile') ? 'text-purple-1' : '' }}">
                            <i class="text-20 icon-person mr-15"></i>
                            Company Profile
                        </a>
                    </div>

                    <div class="sidebar__item">
                        <form action="{{ route('client.logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="d-flex items-center text-17 lh-1 fw-500 text-red-1 bg-transparent border-0" onclick="return confirm('Are you sure you want to logout?')">
                                <i class="text-20 icon-power mr-15"></i>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                @if(session('success'))
                    <div class="alert alert-success mb-30">
                        <div class="alert__body">
                            <p class="text-16 lh-1">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger mb-30">
                        <div class="alert__body">
                            <p class="text-16 lh-1">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger mb-30">
                        <div class="alert__body">
                            @foreach ($errors->all() as $error)
                                <p class="text-16 lh-1">{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                @yield('dashboard_content')
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.alert {
    padding: 20px;
    margin-bottom: 20px;
    border: 1px solid transparent;
    border-radius: 8px;
}

.alert-success {
    background-color: #d4edda;
    border-color: #c3e6cb;
    color: #155724;
}

.alert-danger {
    background-color: #f8d7da;
    border-color: #f5c6cb;
    color: #721c24;
}

.alert__body p {
    margin: 0;
}

.sidebar.-dashboard .sidebar__item {
    padding: 15px 0;
    border-bottom: 1px solid #f0f0f0;
}

.sidebar.-dashboard .sidebar__item:last-child {
    border-bottom: none;
}

.sidebar.-dashboard .sidebar__item a,
.sidebar.-dashboard .sidebar__item button {
    transition: color 0.3s ease;
}

.sidebar.-dashboard .sidebar__item a:hover,
.sidebar.-dashboard .sidebar__item button:hover {
    color: #6440fb !important;
}

.size-40 {
    width: 40px;
    height: 40px;
}

.rounded-full {
    border-radius: 50%;
}
</style>
@endpush
