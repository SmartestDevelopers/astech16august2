@extends('layouts.front')

@section('title', 'Join as Client - AS-Tech Community')
@section('meta_description', 'Join AS-Tech Community as a client. Connect with elite freelancers and get your technology projects completed by expert professionals.')
@section('meta_keywords', 'client registration, hire freelancers, project outsourcing, tech projects, software development, web development')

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
          <h1 class="masthead__title text-white">Connect with Elite Professionals</h1>
          <p class="masthead__text text-white mt-30">Get your technology projects completed by connecting with expert freelancers who deliver exceptional results on time and within budget.</p>
          <div class="masthead__buttons row x-gap-10 y-gap-10 justify-center pt-30">
            <div class="col-12 col-md-auto">
              <div class="d-flex x-gap-15 y-gap-15 justify-center items-center">
                <div class="text-white">✓ Vetted Professionals</div>
                <div class="text-white">✓ Quality Assurance</div>
                <div class="text-white">✓ Flexible Budgets</div>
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
              <h2 class="sectionTitle__title">Client Application</h2>
              <div class="sectionTitle__decoration">
                <div style="width: 60px; height: 4px; background: linear-gradient(90deg, #10b981 0%, #059669 100%); margin: 15px auto; border-radius: 2px;"></div>
              </div>
              <p class="sectionTitle__text mt-10">Join our network of successful clients and connect with top-tier technology professionals for your projects.</p>
            </div>
            
            <!-- Already have account link -->
            <div class="d-flex justify-center items-center mt-30">
              <span class="text-14 text-dark-1 mr-10">Already have an account?</span>
              <a href="{{ route('client.login') }}" class="button -underline -purple-1 text-purple-1 text-14">Login as Client</a>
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

          <!-- Professional Application Form -->
          <form action="{{ route('client.store') }}" method="POST" enctype="multipart/form-data" class="contact-form-to-email">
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
                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Phone Number *</label>
                <input type="tel" name="phone" class="form-control" placeholder="+1 (555) 123-4567" required value="{{ old('phone') }}">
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
              
              <!-- Business Information Section -->
              <div class="col-12">
                <h4 class="text-20 fw-500 text-dark-1 mb-20 mt-40">Business Information</h4>
                <div class="border-top-light pt-20"></div>
              </div>
              
              <!-- Company Name -->
              <div class="col-lg-6 col-md-6">
                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Company Name</label>
                <input type="text" name="company_name" class="form-control" placeholder="Your company name" value="{{ old('company_name') }}">
              </div>
              
              <!-- Industry -->
              <div class="col-lg-6 col-md-6">
                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Industry *</label>
                <select name="industry" class="form-control" required>
                  <option value="">Select your industry</option>
                  <option value="Technology" {{ old('industry') == 'Technology' ? 'selected' : '' }}>Technology</option>
                  <option value="Healthcare" {{ old('industry') == 'Healthcare' ? 'selected' : '' }}>Healthcare</option>
                  <option value="Finance" {{ old('industry') == 'Finance' ? 'selected' : '' }}>Finance</option>
                  <option value="Education" {{ old('industry') == 'Education' ? 'selected' : '' }}>Education</option>
                  <option value="E-commerce" {{ old('industry') == 'E-commerce' ? 'selected' : '' }}>E-commerce</option>
                  <option value="Marketing" {{ old('industry') == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                  <option value="Real Estate" {{ old('industry') == 'Real Estate' ? 'selected' : '' }}>Real Estate</option>
                  <option value="Manufacturing" {{ old('industry') == 'Manufacturing' ? 'selected' : '' }}>Manufacturing</option>
                  <option value="Other" {{ old('industry') == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
              </div>
              
              <!-- Region -->
              <div class="col-lg-6 col-md-6">
                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Location *</label>
                <select name="region" class="form-control" required>
                  <option value="">Select your country/region</option>
                  <option value="Pakistan" {{ old('region') == 'Pakistan' ? 'selected' : '' }}>Pakistan</option>
                  <option value="India" {{ old('region') == 'India' ? 'selected' : '' }}>India</option>
                  <option value="Bangladesh" {{ old('region') == 'Bangladesh' ? 'selected' : '' }}>Bangladesh</option>
                  <option value="USA" {{ old('region') == 'USA' ? 'selected' : '' }}>United States</option>
                  <option value="UK" {{ old('region') == 'UK' ? 'selected' : '' }}>United Kingdom</option>
                  <option value="Canada" {{ old('region') == 'Canada' ? 'selected' : '' }}>Canada</option>
                  <option value="Australia" {{ old('region') == 'Australia' ? 'selected' : '' }}>Australia</option>
                  <option value="UAE" {{ old('region') == 'UAE' ? 'selected' : '' }}>UAE</option>
                  <option value="Other" {{ old('region') == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
              </div>
              
              <!-- Budget Range -->
              <div class="col-lg-6 col-md-6">
                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Budget Range</label>
                <select name="budget_range" class="form-control">
                  <option value="">Select budget range</option>
                  <option value="$500 - $1,000" {{ old('budget_range') == '$500 - $1,000' ? 'selected' : '' }}>$500 - $1,000</option>
                  <option value="$1,000 - $5,000" {{ old('budget_range') == '$1,000 - $5,000' ? 'selected' : '' }}>$1,000 - $5,000</option>
                  <option value="$5,000 - $10,000" {{ old('budget_range') == '$5,000 - $10,000' ? 'selected' : '' }}>$5,000 - $10,000</option>
                  <option value="$10,000 - $25,000" {{ old('budget_range') == '$10,000 - $25,000' ? 'selected' : '' }}>$10,000 - $25,000</option>
                  <option value="$25,000+" {{ old('budget_range') == '$25,000+' ? 'selected' : '' }}>$25,000+</option>
                </select>
              </div>
              
              <!-- Project Information Section -->
              <div class="col-12">
                <h4 class="text-20 fw-500 text-dark-1 mb-20 mt-40">Project Information</h4>
                <div class="border-top-light pt-20"></div>
              </div>
              
              <!-- Project Description -->
              <div class="col-12">
                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Project Description</label>
                <textarea name="project_description" class="form-control" rows="4" placeholder="Describe your project needs, goals, and requirements...">{{ old('project_description') }}</textarea>
              </div>
              
              <!-- Required Skills -->
              <div class="col-lg-6 col-md-6">
                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Required Skills</label>
                <input type="text" name="required_skills" class="form-control" placeholder="e.g., PHP, Laravel, JavaScript, MySQL" value="{{ old('required_skills') }}">
              </div>
              
              <!-- Timeline -->
              <div class="col-lg-6 col-md-6">
                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Expected Timeline</label>
                <select name="timeline" class="form-control">
                  <option value="">Select timeline</option>
                  <option value="1-2 weeks" {{ old('timeline') == '1-2 weeks' ? 'selected' : '' }}>1-2 weeks</option>
                  <option value="3-4 weeks" {{ old('timeline') == '3-4 weeks' ? 'selected' : '' }}>3-4 weeks</option>
                  <option value="1-2 months" {{ old('timeline') == '1-2 months' ? 'selected' : '' }}>1-2 months</option>
                  <option value="3-6 months" {{ old('timeline') == '3-6 months' ? 'selected' : '' }}>3-6 months</option>
                  <option value="6+ months" {{ old('timeline') == '6+ months' ? 'selected' : '' }}>6+ months</option>
                </select>
              </div>
              
              <!-- Website -->
              <div class="col-lg-6 col-md-6">
                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">Website URL</label>
                <input type="url" name="website" class="form-control" placeholder="https://yourwebsite.com" value="{{ old('website') }}">
              </div>
              
              <!-- LinkedIn -->
              <div class="col-lg-6 col-md-6">
                <label class="text-16 lh-1 fw-500 text-dark-1 mb-10">LinkedIn Profile</label>
                <input type="url" name="linkedin" class="form-control" placeholder="https://linkedin.com/in/yourprofile" value="{{ old('linkedin') }}">
              </div>
              
              <!-- Submit Button -->
              <div class="col-12">
                <div class="d-flex justify-center pt-30">
                  <button type="submit" class="button -md -purple-1 text-white">
                    Submit Application
                    <div class="icon-arrow-top-right ml-10"></div>
                  </button>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- JavaScript for password toggle -->
<script>
function togglePassword() {
    const passwordField = document.getElementById('passwordField');
    const toggleIcon = document.getElementById('toggleIcon');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        toggleIcon.classList.remove('icon-eye');
        toggleIcon.classList.add('icon-eye-slash');
    } else {
        passwordField.type = 'password';
        toggleIcon.classList.remove('icon-eye-slash');
        toggleIcon.classList.add('icon-eye');
    }
}
</script>
@endsection
