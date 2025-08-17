<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\FreelancerApplication;
use App\FreelancerPortfolio;
use App\FreelancerReview;
use App\FreelancerEarning;
use App\Project;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class FreelancerController extends Controller
{
    /**
     * Show the freelancer dashboard
     */
    public function dashboard()
    {
        $freelancer = session('freelancer_user');
        
        // Refresh freelancer data from database
        $freelancer = FreelancerApplication::find($freelancer->id);
        session(['freelancer_user' => $freelancer]);

        // Get some dashboard stats
        $stats = [
            'profile_completion' => $this->calculateProfileCompletion($freelancer),
            'skills_count' => is_array($freelancer->skills) ? count($freelancer->skills) : 0,
            'projects_completed' => 0, // Placeholder for future implementation
            'reviews_count' => 0, // Placeholder for future implementation
        ];

        return view('freelancer.dashboard', compact('freelancer', 'stats'));
    }

    /**
     * Show the freelancer profile page
     */
    public function profile()
    {
        $freelancer = session('freelancer_user');
        
        // Refresh freelancer data from database
        $freelancer = FreelancerApplication::find($freelancer->id);
        session(['freelancer_user' => $freelancer]);

        return view('freelancer.profile', compact('freelancer'));
    }

    /**
     * Update the freelancer profile
     */
    public function updateProfile(Request $request)
    {
        $freelancer = session('freelancer_user');
        $freelancerModel = FreelancerApplication::find($freelancer->id);

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string',
            'profession' => 'nullable|string|max:255',
            'region' => 'nullable|string|max:255',
            'about' => 'required|string',
            'portfolio_link' => 'nullable|url',
            'linkedin' => 'nullable|string',
            'fiverr' => 'nullable|string',
            'facebook' => 'nullable|string',
            'upwork' => 'nullable|string',
            'picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except(['picture', 'email']);

        // Handle file upload
        if ($request->hasFile('picture')) {
            // Delete old picture if it exists
            if ($freelancerModel->picture) {
                Storage::disk('public')->delete($freelancerModel->picture);
            }
            
            $data['picture'] = $request->file('picture')->store('freelancer-pictures', 'public');
        }

        $freelancerModel->update($data);
        
        // Update session data
        session(['freelancer_user' => $freelancerModel->fresh()]);

        return redirect()->route('freelancer.profile')
                         ->with('success', 'Profile updated successfully!');
    }

    /**
     * Show the skills management page
     */
    public function skills()
    {
        $freelancer = session('freelancer_user');
        
        // Refresh freelancer data from database
        $freelancer = FreelancerApplication::find($freelancer->id);
        session(['freelancer_user' => $freelancer]);

        // Common skills suggestions
        $skillSuggestions = [
            'Programming' => ['PHP', 'JavaScript', 'Python', 'Java', 'C#', 'Ruby', 'Go', 'Rust'],
            'Web Development' => ['HTML', 'CSS', 'React', 'Vue.js', 'Angular', 'Laravel', 'Django', 'Express.js'],
            'Mobile Development' => ['React Native', 'Flutter', 'Swift', 'Kotlin', 'Ionic'],
            'Database' => ['MySQL', 'PostgreSQL', 'MongoDB', 'Redis', 'SQLite'],
            'Cloud & DevOps' => ['AWS', 'Azure', 'Google Cloud', 'Docker', 'Kubernetes', 'CI/CD'],
            'Design' => ['Adobe Photoshop', 'Figma', 'Sketch', 'Illustrator', 'UI/UX Design'],
            'Digital Marketing' => ['SEO', 'Google Ads', 'Facebook Ads', 'Content Marketing', 'Email Marketing'],
        ];

        return view('freelancer.skills', compact('freelancer', 'skillSuggestions'));
    }

    /**
     * Update freelancer skills
     */
    public function updateSkills(Request $request)
    {
        $freelancer = session('freelancer_user');
        $freelancerModel = FreelancerApplication::find($freelancer->id);

        $request->validate([
            'skills' => 'array|max:50',
            'skills.*' => 'string|max:100',
            'new_skill' => 'nullable|string|max:100',
        ]);

        $skills = $request->skills ?? [];
        
        // Add new skill if provided
        if ($request->new_skill && !in_array($request->new_skill, $skills)) {
            $skills[] = $request->new_skill;
        }

        // Remove empty skills and duplicates
        $skills = array_unique(array_filter($skills));

        $freelancerModel->update(['skills' => $skills]);
        
        // Update session data
        session(['freelancer_user' => $freelancerModel->fresh()]);

        return redirect()->route('freelancer.skills')
                         ->with('success', 'Skills updated successfully!');
    }

    /**
     * Remove a skill
     */
    public function removeSkill($skillIndex)
    {
        $freelancer = session('freelancer_user');
        $freelancerModel = FreelancerApplication::find($freelancer->id);

        $skills = $freelancerModel->skills ?? [];
        
        if (isset($skills[$skillIndex])) {
            unset($skills[$skillIndex]);
            $skills = array_values($skills); // Re-index array
            
            $freelancerModel->update(['skills' => $skills]);
            
            // Update session data
            session(['freelancer_user' => $freelancerModel->fresh()]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Show projects page (placeholder for future implementation)
     */
    public function projects()
    {
        $freelancer = session('freelancer_user');
        return view('freelancer.projects', compact('freelancer'));
    }

    /**
     * Show settings page
     */
    public function settings()
    {
        $freelancer = session('freelancer_user');
        
        // Refresh freelancer data from database
        $freelancer = FreelancerApplication::find($freelancer->id);
        session(['freelancer_user' => $freelancer]);

        return view('freelancer.settings', compact('freelancer'));
    }

    /**
     * Update account settings
     */
    public function updateSettings(Request $request)
    {
        $freelancer = session('freelancer_user');
        $freelancerModel = FreelancerApplication::find($freelancer->id);

        if ($request->has('change_password')) {
            $request->validate([
                'current_password' => 'required',
                'new_password' => 'required|min:6|confirmed',
            ]);

            if (!Hash::check($request->current_password, $freelancerModel->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect']);
            }

            $freelancerModel->update([
                'password' => Hash::make($request->new_password)
            ]);

            return redirect()->route('freelancer.settings')
                             ->with('success', 'Password updated successfully!');
        }

        // Handle other settings updates here
        return redirect()->route('freelancer.settings');
    }

    /**
     * Logout the freelancer
     */
    public function logout()
    {
        session()->forget('freelancer_user');
        return redirect()->route('freelancer.login')
                         ->with('success', 'Logged out successfully!');
    }

    /**
     * Show portfolio management page
     */
    public function portfolio()
    {
        $freelancer = session('freelancer_user');
        $portfolioItems = FreelancerPortfolio::where('freelancer_id', $freelancer->id)
                                            ->orderBy('sort_order')
                                            ->orderBy('created_at', 'desc')
                                            ->get();
        
        return view('freelancer.portfolio.index', compact('freelancer', 'portfolioItems'));
    }

    /**
     * Show create portfolio item form
     */
    public function createPortfolio()
    {
        $freelancer = session('freelancer_user');
        return view('freelancer.portfolio.create', compact('freelancer'));
    }

    /**
     * Store new portfolio item
     */
    public function storePortfolio(Request $request)
    {
        $freelancer = session('freelancer_user');
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'client_name' => 'nullable|string|max:255',
            'project_url' => 'nullable|url',
            'technologies_used' => 'nullable|array',
            'project_budget' => 'nullable|numeric|min:0',
            'completion_days' => 'nullable|integer|min:1',
            'is_featured' => 'boolean'
        ]);

        $data = $request->except('image');
        $data['freelancer_id'] = $freelancer->id;
        
        // Handle image upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('portfolio-images', 'public');
        }

        FreelancerPortfolio::create($data);

        return redirect()->route('freelancer.portfolio')
                         ->with('success', 'Portfolio item added successfully!');
    }

    /**
     * Show edit portfolio item form
     */
    public function editPortfolio(FreelancerPortfolio $portfolio)
    {
        $freelancer = session('freelancer_user');
        
        // Check if this portfolio item belongs to the logged-in freelancer
        if ($portfolio->freelancer_id !== $freelancer->id) {
            abort(403, 'Unauthorized access');
        }
        
        return view('freelancer.portfolio.edit', compact('freelancer', 'portfolio'));
    }

    /**
     * Update portfolio item
     */
    public function updatePortfolio(Request $request, FreelancerPortfolio $portfolio)
    {
        $freelancer = session('freelancer_user');
        
        // Check if this portfolio item belongs to the logged-in freelancer
        if ($portfolio->freelancer_id !== $freelancer->id) {
            abort(403, 'Unauthorized access');
        }
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'client_name' => 'nullable|string|max:255',
            'project_url' => 'nullable|url',
            'technologies_used' => 'nullable|array',
            'project_budget' => 'nullable|numeric|min:0',
            'completion_days' => 'nullable|integer|min:1',
            'is_featured' => 'boolean'
        ]);

        $data = $request->except('image');
        
        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($portfolio->image) {
                Storage::disk('public')->delete($portfolio->image);
            }
            $data['image'] = $request->file('image')->store('portfolio-images', 'public');
        }

        $portfolio->update($data);

        return redirect()->route('freelancer.portfolio')
                         ->with('success', 'Portfolio item updated successfully!');
    }

    /**
     * Delete portfolio item
     */
    public function deletePortfolio(FreelancerPortfolio $portfolio)
    {
        $freelancer = session('freelancer_user');
        
        // Check if this portfolio item belongs to the logged-in freelancer
        if ($portfolio->freelancer_id !== $freelancer->id) {
            abort(403, 'Unauthorized access');
        }
        
        // Delete image file
        if ($portfolio->image) {
            Storage::disk('public')->delete($portfolio->image);
        }
        
        $portfolio->delete();

        return redirect()->route('freelancer.portfolio')
                         ->with('success', 'Portfolio item deleted successfully!');
    }

    /**
     * Show earnings page
     */
    public function earnings()
    {
        $freelancer = session('freelancer_user');
        
        $earnings = FreelancerEarning::where('freelancer_id', $freelancer->id)
                                   ->with('project')
                                   ->orderBy('earned_at', 'desc')
                                   ->paginate(20);
        
        $totalEarnings = FreelancerEarning::where('freelancer_id', $freelancer->id)
                                         ->completed()
                                         ->sum('net_amount');
        
        $pendingEarnings = FreelancerEarning::where('freelancer_id', $freelancer->id)
                                          ->pending()
                                          ->sum('net_amount');
        
        $withdrawnEarnings = FreelancerEarning::where('freelancer_id', $freelancer->id)
                                            ->where('status', 'withdrawn')
                                            ->sum('net_amount');
        
        $stats = [
            'total_earnings' => $totalEarnings,
            'pending_earnings' => $pendingEarnings,
            'withdrawn_earnings' => $withdrawnEarnings,
            'available_balance' => $totalEarnings - $withdrawnEarnings
        ];
        
        return view('freelancer.earnings', compact('freelancer', 'earnings', 'stats'));
    }

    /**
     * Show reviews page
     */
    public function reviews()
    {
        $freelancer = session('freelancer_user');
        
        $reviews = FreelancerReview::where('freelancer_id', $freelancer->id)
                                 ->with('client')
                                 ->orderBy('created_at', 'desc')
                                 ->paginate(10);
        
        $averageRating = FreelancerReview::where('freelancer_id', $freelancer->id)
                                        ->avg('rating');
        
        $ratingBreakdown = FreelancerReview::where('freelancer_id', $freelancer->id)
                                         ->select('rating', DB::raw('count(*) as count'))
                                         ->groupBy('rating')
                                         ->orderBy('rating', 'desc')
                                         ->get()
                                         ->pluck('count', 'rating')
                                         ->toArray();
        
        // Fill in missing ratings with 0
        for ($i = 1; $i <= 5; $i++) {
            if (!isset($ratingBreakdown[$i])) {
                $ratingBreakdown[$i] = 0;
            }
        }
        ksort($ratingBreakdown);
        
        return view('freelancer.reviews', compact('freelancer', 'reviews', 'averageRating', 'ratingBreakdown'));
    }

    /**
     * Calculate profile completion percentage
     */
    private function calculateProfileCompletion($freelancer)
    {
        $fields = ['name', 'phone', 'profession', 'region', 'about', 'skills', 'portfolio_link'];
        $completedFields = 0;

        foreach ($fields as $field) {
            if ($field === 'skills') {
                if (is_array($freelancer->skills) && count($freelancer->skills) > 0) {
                    $completedFields++;
                }
            } else {
                if (!empty($freelancer->$field)) {
                    $completedFields++;
                }
            }
        }

        return round(($completedFields / count($fields)) * 100);
    }
}
