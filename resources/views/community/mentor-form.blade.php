@extends('layouts.front')

@section('title', 'Join as Mentor - AS-Tech Community')
@section('meta_description', 'Join AS-Tech Community as a mentor. Share your expertise and guide the next generation of technology professionals.')
@section('meta_keywords', 'mentor registration, tech mentorship, career guidance, professional development, expertise sharing')

@section('content')
<!-- Professional Page Header -->
<section class="masthead -type-1 js-masthead">
  <div class="masthead__bg">
    <div class="bg-image js-lazy" data-bg="{{ asset('template/img/home-2/masthead/bg.png') }}"></div>
  </div>
  <div class="container">
    <div class="row justify-center text-center">
      <div class="col-xl-8 col-lg-9">
        <div class="masthead__content">
          <h1 class="masthead__title text-white">Join as a Mentor</h1>
          <p class="masthead__text text-white mt-30">Share your expertise and guide the next generation of professionals in their technology careers and projects.</p>
          <div class="masthead__buttons row x-gap-10 y-gap-10 justify-center pt-30">
            <div class="col-12 col-md-auto">
              <div class="d-flex x-gap-15 y-gap-15 justify-center items-center">
                <div class="text-white">✓ Share Knowledge</div>
                <div class="text-white">✓ Guide Professionals</div>
                <div class="text-white">✓ Make Impact</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Professional Application Form Section -->
<section class="layout-pt-lg layout-pb-lg">
  <div class="container">
    <div class="row justify-center">
      <div class="col-xl-8 col-lg-10">
        <div class="contactForm -type-1 rounded-8 px-40 py-40 md:px-25 md:py-30 bg-white shadow-4">
          <!-- Form Header -->
          <div class="text-center mb-40">
            <div class="sectionTitle">
              <h2 class="sectionTitle__title">Mentor Registration</h2>
              <div class="sectionTitle__decoration">
                <div style="width: 60px; height: 4px; background: linear-gradient(90deg, #6366f1 0%, #4f46e5 100%); margin: 15px auto; border-radius: 2px;"></div>
              </div>
              <p class="sectionTitle__text mt-10">Join our mentor network and help shape the future of technology by sharing your knowledge and experience.</p>
            </div>
            
            <!-- Already have account link -->
            <div class="d-flex justify-center items-center mt-30">
              <span class="text-14 text-dark-1 mr-10">Already have an account?</span>
              <a href="{{ route('mentor.login') }}" class="button -underline -purple-1 text-purple-1 text-14">Login as Mentor</a>
            </div>
          </div>

          <!-- Success/Error Messages -->
          @if(session('success'))
            <div class="alert -green mb-30">
              <div class="alert__content">
                <div class="d-flex items-center">
                  <div class="icon-check-circle text-20 mr-10"></div>
                  <div class="text-15">{{ session('success') }}</div>
                </div>
              </div>
            </div>
          @endif

          @if($errors->any())
            <div class="alert -red mb-30">
              <div class="alert__content">
                <div class="d-flex items-start">
                  <div class="icon-alert-circle text-20 mr-10 mt-2"></div>
                  <div>
                    <div class="text-15 fw-500 mb-5">Please correct the following errors:</div>
                    <ul class="text-14">
                      @foreach($errors->all() as $error)
                        <li class="mt-5">{{ $error }}</li>
                      @endforeach
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          @endif

          <!-- Professional Mentor Registration Form -->
          <form action="{{ route('mentor.store') }}" method="POST" enctype="multipart/form-data" class="contact-form-to-email">
            @csrf
            
            <div class="row x-gap-30 y-gap-30">
              <!-- Personal Information Section -->
              <div class="col-12">
                <h4 class="text-20 fw-500 text-dark-1 mb-20">Personal Information</h4>
                <div class="border-top-light pt-20"></div>
              </div>
              
              <!-- Full Name -->
              <div class="col-lg-6 col-md-6">
                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Full Name *</label>
                <input type="text" name="name" class="form-control" placeholder="Enter your full name" required value="{{ old('name') }}">
              </div>
              
              <!-- Email -->
              <div class="col-lg-6 col-md-6">
                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Email Address *</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email address" required value="{{ old('email') }}">
              </div>
              
              <!-- Phone -->
              <div class="col-lg-6 col-md-6">
                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Phone Number</label>
                <input type="tel" name="phone" class="form-control" placeholder="+1 (555) 123-4567" value="{{ old('phone') }}">
              </div>
              
              <!-- Password -->
              <div class="col-lg-6 col-md-6">
                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Password *</label>
                <div class="relative">
                  <input type="password" name="password" id="passwordField" class="form-control" placeholder="Minimum 6 characters" required>
                  <div class="absolute-right-center pr-15 cursor-pointer" onclick="togglePassword()">
                    <i class="icon-eye text-16 text-light-1" id="toggleIcon"></i>
                  </div>
                </div>
              </div>
              
              <!-- Professional Information Section -->
              <div class="col-12">
                <h4 class="text-20 fw-500 text-dark-1 mb-20 mt-40">Professional Information</h4>
                <div class="border-top-light pt-20"></div>
              </div>
              
              <!-- Profession -->
              <div class="col-lg-6 col-md-6">
                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Profession *</label>
                <input type="text" name="profession" class="form-control" placeholder="e.g., Senior Software Engineer" required value="{{ old('profession') }}">
              </div>
              
              <!-- Experience -->
              <div class="col-lg-6 col-md-6">
                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Experience (years) *</label>
                <select name="experience_years" class="form-control" required>
                  <option value="">Select years of experience</option>
                  <option value="1-2" {{ old('experience_years') == '1-2' ? 'selected' : '' }}>1-2 years</option>
                  <option value="3-5" {{ old('experience_years') == '3-5' ? 'selected' : '' }}>3-5 years</option>
                  <option value="6-10" {{ old('experience_years') == '6-10' ? 'selected' : '' }}>6-10 years</option>
                  <option value="11-15" {{ old('experience_years') == '11-15' ? 'selected' : '' }}>11-15 years</option>
                  <option value="15+" {{ old('experience_years') == '15+' ? 'selected' : '' }}>15+ years</option>
                </select>
              </div>
              
              <!-- Areas of Expertise -->
              <div class="col-12">
                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Areas of Expertise *</label>
                <input type="text" name="expertise_areas" class="form-control" placeholder="e.g., Web Development, Cloud Computing, Cybersecurity" required value="{{ old('expertise_areas') }}">
                <div class="text-13 text-light-1 mt-5">Comma-separated list of your areas of expertise</div>
              </div>
              
              <!-- Bio -->
              <div class="col-12">
                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Professional Bio *</label>
                <textarea name="bio" class="form-control" rows="5" placeholder="Tell us about your professional background, achievements, and mentoring philosophy..." required>{{ old('bio') }}</textarea>
                <div class="text-13 text-light-1 mt-5">Share your experience and what makes you a great mentor (minimum 100 characters)</div>
              </div>
              
              <!-- Education & Certifications -->
              <div class="col-lg-6 col-md-6">
                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Education</label>
                <input type="text" name="education" class="form-control" placeholder="e.g., MS Computer Science, Stanford University" value="{{ old('education') }}">
              </div>
              
              <div class="col-lg-6 col-md-6">
                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Certifications</label>
                <input type="text" name="certifications" class="form-control" placeholder="e.g., AWS Solutions Architect, PMP" value="{{ old('certifications') }}">
              </div>
              
              <!-- Mentorship Details -->
              <div class="col-12">
                <h4 class="text-20 fw-500 text-dark-1 mb-20 mt-40">Mentorship Preferences</h4>
                <div class="border-top-light pt-20"></div>
              </div>
              
              <!-- Availability -->
              <div class="col-lg-6 col-md-6">
                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Availability</label>
                <select name="availability" class="form-control">
                  <option value="">Select availability</option>
                  <option value="Weekends" {{ old('availability') == 'Weekends' ? 'selected' : '' }}>Weekends</option>
                  <option value="Evenings" {{ old('availability') == 'Evenings' ? 'selected' : '' }}>Evenings</option>
                  <option value="Flexible" {{ old('availability') == 'Flexible' ? 'selected' : '' }}>Flexible</option>
                  <option value="Limited" {{ old('availability') == 'Limited' ? 'selected' : '' }}>Limited</option>
                </select>
              </div>
              
              <!-- Mentorship Type -->
              <div class="col-lg-6 col-md-6">
                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Mentorship Type</label>
                <select name="mentorship_type" class="form-control">
                  <option value="">Select mentorship type</option>
                  <option value="1:1" {{ old('mentorship_type') == '1:1' ? 'selected' : '' }}>One-on-One</option>
                  <option value="Group" {{ old('mentorship_type') == 'Group' ? 'selected' : '' }}>Group Sessions</option>
                  <option value="Remote" {{ old('mentorship_type') == 'Remote' ? 'selected' : '' }}>Remote Only</option>
                  <option value="In-person" {{ old('mentorship_type') == 'In-person' ? 'selected' : '' }}>In-Person</option>
                  <option value="Both" {{ old('mentorship_type') == 'Both' ? 'selected' : '' }}>Both Remote & In-Person</option>
                </select>
              </div>
              
              <!-- Portfolio & Links Section -->
              <div class="col-12">
                <h4 class="text-20 fw-500 text-dark-1 mb-20 mt-40">Professional Links</h4>
                <div class="border-top-light pt-20"></div>
              </div>
              
              <!-- Portfolio Link -->
              <div class="col-lg-6 col-md-6">
                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Portfolio/Website URL</label>
                <input type="url" name="portfolio_link" class="form-control" placeholder="https://yourportfolio.com" value="{{ old('portfolio_link') }}">
              </div>
              
              <!-- LinkedIn -->
              <div class="col-lg-6 col-md-6">
                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">LinkedIn Profile</label>
                <input type="url" name="linkedin" class="form-control" placeholder="https://linkedin.com/in/yourprofile" value="{{ old('linkedin') }}">
              </div>
              
              <!-- Profile Picture -->
              <div class="col-12">
                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Professional Profile Picture</label>
                <input type="file" name="picture" class="form-control" accept="image/*">
                <div class="text-13 text-light-1 mt-5">Upload a professional headshot (JPG, PNG, max 2MB)</div>
              </div>
              
              <!-- Volunteer Option -->
              <div class="col-12">
                <div class="form-checkbox d-flex items-center">
                  <input type="checkbox" name="willing_to_volunteer" class="form-checkbox__input" {{ old('willing_to_volunteer') ? 'checked' : '' }}>
                  <div class="form-checkbox__mark">
                    <div class="form-checkbox__icon icon-check"></div>
                  </div>
                  <div class="text-15 text-dark-1 ml-10">
                    <strong>Willing to volunteer</strong><br>
                    <span class="text-13 text-light-1">I am open to providing pro-bono mentorship to deserving candidates</span>
                  </div>
                </div>
              </div>
              
              <!-- Terms & Submit -->
              <div class="col-12">
                <div class="form-checkbox d-flex items-center mb-30">
                  <input type="checkbox" class="form-checkbox__input" required>
                  <div class="form-checkbox__mark">
                    <div class="form-checkbox__icon icon-check"></div>
                  </div>
                  <div class="text-14 text-dark-1 ml-10">
                    I agree to the <a href="#" class="text-purple-1">Terms of Service</a> and <a href="#" class="text-purple-1">Privacy Policy</a>
                  </div>
                </div>
              </div>
              
              <!-- Submit Button -->
              <div class="col-12">
                <button type="submit" class="button -md text-white col-12" style="background: linear-gradient(90deg, #6366f1 0%, #4f46e5 100%);">
                  <i class="icon-arrow-top-right text-16 mr-10"></i>
                  Submit Application
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
    function togglePassword() {
        const passwordField = document.getElementById('passwordField');
        const toggleIcon = document.getElementById('toggleIcon');
        
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            toggleIcon.className = 'icon-eye-slash text-16 text-light-1';
        } else {
            passwordField.type = 'password';
            toggleIcon.className = 'icon-eye text-16 text-light-1';
        }
    }
</script>
@endsection


