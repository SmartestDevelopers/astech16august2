<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\FreelancerApplication;
use App\ClientApplication;
use App\MentorApplication;
use App\Models\Freelancer;
use App\Mentor;
use App\Client;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CommunityController extends Controller
{
    // Show freelancer registration form
    public function freelancerForm()
    {
        return view('community.freelancer-form');
    }

    // Store freelancer application
    public function storeFreelancer(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string',
            'email' => 'required|email|unique:freelancers,email',
            'password' => 'required|min:6',
            'profession' => 'nullable|string',
            'region' => 'nullable|string',
            'about' => 'required|string',
            'portfolio_link' => 'nullable|url',
            'linkedin' => 'nullable|string',
            'fiverr' => 'nullable|string',
            'facebook' => 'nullable|string',
            'upwork' => 'nullable|string',
            'picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Start with clean data array
        $data = [];
        
        // Required fields
        $data['name'] = $request->input('name');
        $data['email'] = $request->input('email');
        $data['password'] = $request->input('password'); // Will be hashed in model mutator
        $data['phone'] = $request->input('phone');
        $data['about'] = $request->input('about');
        
        // Optional fields - only include if not empty
        if ($request->filled('profession')) {
            $data['profession'] = $request->input('profession');
        }
        
        if ($request->filled('region')) {
            $data['region'] = $request->input('region');
        }
        
        if ($request->filled('portfolio_link')) {
            $data['portfolio_link'] = $request->input('portfolio_link');
        }
        
        if ($request->filled('linkedin')) {
            $data['linkedin'] = $request->input('linkedin');
        }
        
        if ($request->filled('fiverr')) {
            $data['fiverr'] = $request->input('fiverr');
        }
        
        if ($request->filled('facebook')) {
            $data['facebook'] = $request->input('facebook');
        }
        
        if ($request->filled('upwork')) {
            $data['upwork'] = $request->input('upwork');
        }
        
        // Handle skills (can come as JSON string from form or array)
        if ($request->has('skills') && !empty($request->input('skills'))) {
            $skillsInput = $request->input('skills');
            
            if (is_string($skillsInput)) {
                // If it's a JSON string from the form, decode it
                $skills = json_decode($skillsInput, true);
                if (!is_array($skills)) {
                    // If JSON decode failed, try comma-separated
                    $skills = explode(',', $skillsInput);
                }
            } else {
                $skills = is_array($skillsInput) ? $skillsInput : [];
            }
            
            $data['skills'] = array_map('trim', array_filter($skills));
        } else {
            $data['skills'] = []; // Empty array for JSON field
        }

        // Handle file upload
        if ($request->hasFile('picture')) {
            $data['picture'] = $request->file('picture')->store('freelancer-pictures', 'public');
        }

        $data['apply_for_interview'] = $request->has('apply_for_interview');
        
        // Set required default values for freelancer table
        $data['bio'] = $data['about'];
        $data['title'] = $data['profession'] ?? 'Freelancer';
        $data['location'] = $data['region'] ?? 'Not specified';
        $data['hourly_rate'] = 0;
        $data['experience_years'] = 1;
        
        // Set optional linked fields only if source exists
        if (isset($data['picture'])) {
            $data['profile_image'] = $data['picture'];
        }
        
        if (isset($data['linkedin'])) {
            $data['linkedin_url'] = $data['linkedin'];
        }
        
        $data['is_active'] = true;
        $data['is_verified'] = true; // Auto-approve for now

        try {
            // Create freelancer directly in main table using our custom create method
            $freelancer = Freelancer::create($data);

            // Log the freelancer in by storing in session
            session(['freelancer_user' => $freelancer]);

            // Redirect to freelancer dashboard
            return redirect()->route('freelancer.dashboard')->with('success', 'Your freelancer registration has been completed successfully! Welcome to your dashboard.');
        } catch (\Exception $e) {
            \Log::error('Freelancer creation failed: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Registration failed. Please try again. Error: ' . $e->getMessage()]);
        }
    }

    // Show client registration form
    public function clientForm()
    {
        return view('community.client-form');
    }

    // Store client application
    public function storeClient(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'password' => 'required|min:6',
            'phone' => 'nullable|string',
            'company_name' => 'nullable|string',
            'industry' => 'nullable|string',
            'project_description' => 'nullable|string',
            'budget_range' => 'nullable|string',
            'timeline' => 'nullable|string',
            'region' => 'nullable|string',
            'website' => 'nullable|url',
            'linkedin' => 'nullable|string',
        ]);

        $data = $request->all();
        
        // Handle required skills
        if ($request->has('required_skills')) {
            $skills = is_array($request->required_skills) ? $request->required_skills : explode(',', $request->required_skills);
            $data['required_skills'] = array_filter($skills);
        }

        // Set default values for client table
        $data['contact_email'] = $data['email'];
        $data['contact_phone'] = $data['phone'];
        $data['contact_person_name'] = $data['name'];
        $data['company_name'] = $data['company_name'] ?? $data['name'];
        $data['slug'] = \Str::slug($data['company_name'] ?? $data['name']) . '-' . time();
        $data['description'] = $data['project_description'] ?? 'No description provided';
        $data['industry'] = $data['industry'] ?? 'Technology';
        $data['company_size'] = 'small';
        $data['partnership_type'] = 'one-time';
        $data['partnership_status'] = 'prospect';
        $data['is_active'] = true;
        $data['website_url'] = $data['website'] ?? null;
        $data['linkedin_url'] = $data['linkedin'] ?? null;
        $data['country'] = $data['region'] ?? 'Not specified';

        // Create client directly in main table
        $client = Client::create($data);

        return redirect()->back()->with('success', 'Your client registration has been completed successfully! You can now login to your dashboard.');
    }

    // Show mentor registration form
    public function mentorForm()
    {
        return view('community.mentor-form');
    }

    // Store mentor application
    public function storeMentor(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:mentors,email',
            'password' => 'required|min:6',
            'phone' => 'nullable|string',
            'profession' => 'required|string',
            'experience_years' => 'required|string',
            'expertise_areas' => 'required|string',
            'bio' => 'required|string',
            'education' => 'nullable|string',
            'certifications' => 'nullable|string',
            'availability' => 'nullable|string',
            'mentorship_type' => 'nullable|string',
            'linkedin' => 'nullable|string',
            'portfolio_link' => 'nullable|url',
            'picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Start with clean data array
        $data = [];
        
        // Required fields
        $data['name'] = $request->input('name');
        $data['email'] = $request->input('email');
        $data['password'] = $request->input('password'); // Will be hashed in model mutator
        
        // Optional fields - only include if not empty
        if ($request->filled('phone')) {
            $data['phone'] = $request->input('phone');
        }
        
        $data['profession'] = $request->input('profession');
        
        // Convert experience range to numeric value for int column
        $experienceYears = $request->input('experience_years');
        switch($experienceYears) {
            case '1-2':
                $data['experience_years'] = 2;
                break;
            case '3-5':
                $data['experience_years'] = 5;
                break;
            case '6-10':
                $data['experience_years'] = 10;
                break;
            case '11-15':
                $data['experience_years'] = 15;
                break;
            case '15+':
                $data['experience_years'] = 20;
                break;
            default:
                $data['experience_years'] = intval($experienceYears) ?: 1;
        }
        
        $data['bio'] = $request->input('bio');
        
        if ($request->filled('education')) {
            $data['education'] = $request->input('education');
        }
        
        if ($request->filled('certifications')) {
            $data['certifications'] = $request->input('certifications');
        }
        
        if ($request->filled('availability')) {
            $data['availability'] = $request->input('availability');
        }
        
        if ($request->filled('mentorship_type')) {
            $data['mentorship_type'] = $request->input('mentorship_type');
        }
        
        if ($request->filled('linkedin')) {
            $data['linkedin'] = $request->input('linkedin');
        }
        
        if ($request->filled('portfolio_link')) {
            $data['portfolio_link'] = $request->input('portfolio_link');
        }
        
        // Handle file upload
        if ($request->hasFile('picture')) {
            $data['picture'] = $request->file('picture')->store('mentor-pictures', 'public');
        }

        $data['willing_to_volunteer'] = $request->has('willing_to_volunteer');
        
        // Set required default values for mentor table
        $data['title'] = $data['profession'];
        $data['location'] = 'Not specified';
        
        // Set optional linked fields only if source exists
        if (isset($data['picture'])) {
            $data['profile_image'] = $data['picture'];
        }
        
        if (isset($data['linkedin'])) {
            $data['linkedin_url'] = $data['linkedin'];
        }
        
        if (isset($data['portfolio_link'])) {
            $data['personal_website'] = $data['portfolio_link'];
        }
        
        $data['is_active'] = true;
        $data['is_verified'] = true; // Auto-approve for now
        $data['accepting_new_mentees'] = true;
        
        // Convert expertise_areas string to array for JSON field
        if ($request->filled('expertise_areas')) {
            $expertiseAreas = explode(',', $request->input('expertise_areas'));
            $data['expertise_areas'] = array_map('trim', array_filter($expertiseAreas));
        } else {
            $data['expertise_areas'] = []; // Empty array for JSON field
        }

        try {
            // Create mentor directly in main table
            $mentor = Mentor::create($data);

            // Log the mentor in by storing in session
            session(['mentor_user' => $mentor]);

            // Redirect to mentor dashboard
            return redirect()->route('mentor.dashboard')->with('success', 'Your mentor registration has been completed successfully! Welcome to your dashboard.');
        } catch (\Exception $e) {
            \Log::error('Mentor creation failed: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Registration failed. Please try again. Error: ' . $e->getMessage()]);
        }
    }

    // Login forms
    public function freelancerLogin()
    {
        return view('community.freelancer-login');
    }

    public function clientLogin()
    {
        return view('community.client-login');
    }

    public function mentorLogin()
    {
        return view('community.mentor-login');
    }

    // Login authentication (basic implementation)
    public function authenticateFreelancer(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $freelancer = Freelancer::where('email', $request->email)
                                ->where('is_active', true)
                                ->first();

        if ($freelancer && Hash::check($request->password, $freelancer->password)) {
            // Store in session or implement your authentication logic
            session(['freelancer_user' => $freelancer]);
            return redirect()->intended(route('freelancer.dashboard'));
        }

        return back()->withErrors(['email' => 'Invalid credentials. Please check your email and password.']);
    }

    public function authenticateClient(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $client = Client::where('email', $request->email)
                        ->where('is_active', true)
                        ->first();

        if ($client && Hash::check($request->password, $client->password)) {
            session(['client_user' => $client]);
            return redirect()->intended(route('client.dashboard'));
        }

        return back()->withErrors(['email' => 'Invalid credentials. Please check your email and password.']);
    }

    public function authenticateMentor(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $mentor = Mentor::where('email', $request->email)
                        ->where('is_active', true)
                        ->first();

        if ($mentor && Hash::check($request->password, $mentor->password)) {
            session(['mentor_user' => $mentor]);
            return redirect()->intended(route('mentor.dashboard'));
        }

        return back()->withErrors(['email' => 'Invalid credentials. Please check your email and password.']);
    }
}
