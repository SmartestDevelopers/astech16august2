@extends('layouts.freelancer')

@section('title', 'Settings - AS-Tech Community')

@section('dashboard_content')
<div class="dashboard__content">
    <div class="row y-gap-30">
        <div class="col-12">
            <h1 class="text-30 lh-12 fw-700">Account Settings</h1>
            <p class="text-15 text-light-1">Manage your account security and preferences</p>
        </div>
    </div>

    <div class="row pt-30">
        <div class="col-lg-8">
            <div class="rounded-16 bg-white -dark-bg-dark-1 shadow-4">
                <div class="d-flex items-center py-20 px-30 border-bottom-light">
                    <h2 class="text-17 lh-1 fw-500">Change Password</h2>
                </div>
                
                <div class="py-30 px-30">
                    <form action="{{ route('freelancer.settings.update') }}" method="POST">
                        @csrf
                        <input type="hidden" name="change_password" value="1">
                        
                        <div class="row y-gap-20">
                            <div class="col-12">
                                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Current Password *</label>
                                <input type="password" name="current_password" required class="form-control" placeholder="Enter your current password">
                            </div>

                            <div class="col-lg-6">
                                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">New Password *</label>
                                <input type="password" name="new_password" required class="form-control" placeholder="Enter new password" minlength="6">
                            </div>

                            <div class="col-lg-6">
                                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Confirm New Password *</label>
                                <input type="password" name="new_password_confirmation" required class="form-control" placeholder="Confirm new password" minlength="6">
                            </div>
                        </div>

                        <div class="border-top-light pt-30 mt-30">
                            <div class="row">
                                <div class="col-auto">
                                    <button type="submit" class="button -md -purple-1 text-white">
                                        <i class="icon-check mr-10"></i>
                                        Update Password
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Account Info -->
            <div class="rounded-16 bg-white -dark-bg-dark-1 shadow-4 mb-30">
                <div class="d-flex items-center py-20 px-30 border-bottom-light">
                    <h2 class="text-17 lh-1 fw-500">Account Information</h2>
                </div>
                
                <div class="py-30 px-30">
                    <div class="y-gap-15">
                        <div class="d-flex justify-between">
                            <span class="text-14 text-light-1">Email:</span>
                            <span class="text-14 fw-500">{{ $freelancer->email }}</span>
                        </div>
                        
                        <div class="d-flex justify-between">
                            <span class="text-14 text-light-1">Status:</span>
                            <span class="px-10 py-2 bg-green-1 text-white rounded-6 text-12 fw-500">{{ ucfirst($freelancer->status) }}</span>
                        </div>
                        
                        <div class="d-flex justify-between">
                            <span class="text-14 text-light-1">Member Since:</span>
                            <span class="text-14 fw-500">{{ $freelancer->created_at->format('M Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Security Tips -->
            <div class="rounded-16 bg-white -dark-bg-dark-1 shadow-4">
                <div class="d-flex items-center py-20 px-30 border-bottom-light">
                    <h2 class="text-17 lh-1 fw-500">Security Tips</h2>
                </div>
                
                <div class="py-30 px-30">
                    <div class="y-gap-20">
                        <div class="d-flex x-gap-15">
                            <div class="size-40 rounded-full bg-purple-1 d-flex items-center justify-center flex-shrink-0">
                                <i class="icon-shield text-16 text-white"></i>
                            </div>
                            <div>
                                <h5 class="text-14 fw-500 mb-5">Strong Password</h5>
                                <p class="text-13 text-light-1">Use at least 8 characters with mix of letters, numbers and symbols.</p>
                            </div>
                        </div>

                        <div class="d-flex x-gap-15">
                            <div class="size-40 rounded-full bg-blue-1 d-flex items-center justify-center flex-shrink-0">
                                <i class="icon-refresh text-16 text-white"></i>
                            </div>
                            <div>
                                <h5 class="text-14 fw-500 mb-5">Regular Updates</h5>
                                <p class="text-13 text-light-1">Change your password regularly to maintain account security.</p>
                            </div>
                        </div>

                        <div class="d-flex x-gap-15">
                            <div class="size-40 rounded-full bg-orange-1 d-flex items-center justify-center flex-shrink-0">
                                <i class="icon-eye-off text-16 text-white"></i>
                            </div>
                            <div>
                                <h5 class="text-14 fw-500 mb-5">Keep it Private</h5>
                                <p class="text-13 text-light-1">Never share your password with anyone or use it on other websites.</p>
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

.size-40 {
    width: 40px;
    height: 40px;
}

.rounded-6 {
    border-radius: 6px;
}

.flex-shrink-0 {
    flex-shrink: 0;
}

.border-top-light {
    border-top: 1px solid #f0f0f0;
}

.bg-green-1 { background-color: #05a34a; }
.bg-blue-1 { background-color: #3b82f6; }
.bg-orange-1 { background-color: #f97316; }
</style>
@endpush
