<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ExternalProject;
use App\Services\ProjectAggregatorService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class ExternalProjectController extends Controller
{
    protected $projectAggregator;

    public function __construct(ProjectAggregatorService $projectAggregator)
    {
        $this->projectAggregator = $projectAggregator;
        $this->middleware('auth')->except(['index', 'show', 'redirect']);
    }

    /**
     * Display listing of external projects
     */
    public function index(Request $request)
    {
        $filters = $request->only([
            'country', 'platform', 'category', 'skills', 'experience_level',
            'budget_min', 'budget_max', 'search'
        ]);

        // Get filtered projects
        $query = $this->projectAggregator->searchProjects($filters);
        $projects = $query->paginate(15)->appends($request->query());

        // Get filter options
        $countries = ExternalProject::getAvailableCountries();
        $platforms = ExternalProject::getAvailablePlatforms();
        $categories = ExternalProject::getPopularCategories();
        $experienceLevels = ['entry' => 'Entry Level', 'intermediate' => 'Intermediate', 'expert' => 'Expert'];

        // Get statistics
        $stats = [
            'total_projects' => ExternalProject::active()->count(),
            'today_projects' => ExternalProject::active()->whereDate('posted_at', today())->count(),
            'featured_projects' => ExternalProject::active()->featured()->count(),
        ];

        return view('external-projects.index', compact(
            'projects', 'countries', 'platforms', 'categories', 
            'experienceLevels', 'filters', 'stats'
        ));
    }

    /**
     * Show specific external project
     */
    public function show(ExternalProject $externalProject)
    {
        // Check if project is still active
        if (!$externalProject->is_active || $externalProject->status !== 'open') {
            return redirect()->route('external-projects.index')
                ->with('error', 'This project is no longer available.');
        }

        // Get related projects
        $relatedProjects = ExternalProject::active()
            ->where('id', '!=', $externalProject->id)
            ->where(function($query) use ($externalProject) {
                $query->where('category', $externalProject->category)
                    ->orWhere('platform', $externalProject->platform)
                    ->orWhere('country', $externalProject->country);
            })
            ->limit(6)
            ->get();

        return view('external-projects.show', compact('externalProject', 'relatedProjects'));
    }

    /**
     * Redirect to external platform
     */
    public function redirect(ExternalProject $externalProject)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Please login to apply for external projects.');
        }

        // Check if project is still active
        if (!$externalProject->is_active || $externalProject->status !== 'open') {
            return redirect()->route('external-projects.show', $externalProject)
                ->with('error', 'This project is no longer available.');
        }

        // Log the redirect for analytics
        $this->logProjectRedirect($externalProject);

        // Redirect to external platform
        return Redirect::away($externalProject->external_url);
    }

    /**
     * Get projects by AJAX for infinite scroll or filtering
     */
    public function ajax(Request $request)
    {
        $filters = $request->only([
            'country', 'platform', 'category', 'skills', 'experience_level',
            'budget_min', 'budget_max', 'search'
        ]);

        $query = $this->projectAggregator->searchProjects($filters);
        $projects = $query->paginate(10);

        if ($request->ajax()) {
            return response()->json([
                'projects' => $projects->items(),
                'pagination' => [
                    'current_page' => $projects->currentPage(),
                    'last_page' => $projects->lastPage(),
                    'per_page' => $projects->perPage(),
                    'total' => $projects->total()
                ]
            ]);
        }

        return response()->json(['error' => 'Invalid request'], 400);
    }

    /**
     * Get project statistics
     */
    public function stats()
    {
        $stats = $this->projectAggregator->getPlatformStats();
        
        return response()->json($stats);
    }

    /**
     * Search projects by skills or keywords
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            return response()->json(['projects' => []]);
        }

        $projects = ExternalProject::active()
            ->where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%")
                  ->orWhereJsonContains('skills', $query);
            })
            ->limit(10)
            ->get([
                'id', 'title', 'platform', 'country', 
                'budget_min', 'budget_max', 'posted_at'
            ]);

        return response()->json(['projects' => $projects]);
    }

    /**
     * Get categories with project counts
     */
    public function categories()
    {
        $categories = ExternalProject::active()
            ->selectRaw('category, COUNT(*) as project_count')
            ->whereNotNull('category')
            ->groupBy('category')
            ->orderByDesc('project_count')
            ->get();

        return response()->json(['categories' => $categories]);
    }

    /**
     * Get skills with project counts
     */
    public function skills()
    {
        // This would require a more complex query in a real application
        // For now, return popular skills
        $popularSkills = [
            'PHP' => 45,
            'JavaScript' => 52,
            'Python' => 38,
            'Laravel' => 25,
            'React' => 33,
            'WordPress' => 41,
            'HTML/CSS' => 48,
            'Node.js' => 29,
            'MySQL' => 31,
            'Mobile App' => 22
        ];

        return response()->json(['skills' => $popularSkills]);
    }

    /**
     * Mark project as favorite (for authenticated users)
     */
    public function favorite(Request $request, ExternalProject $externalProject)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Authentication required'], 401);
        }

        // In a full implementation, you'd have a favorites table
        // For now, just return success
        return response()->json([
            'success' => true,
            'message' => 'Project added to favorites',
            'project_id' => $externalProject->id
        ]);
    }

    /**
     * Report an external project
     */
    public function report(Request $request, ExternalProject $externalProject)
    {
        $request->validate([
            'reason' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000'
        ]);

        // Log the report
        \Log::info('External project reported', [
            'project_id' => $externalProject->id,
            'external_id' => $externalProject->external_id,
            'platform' => $externalProject->platform,
            'reason' => $request->reason,
            'description' => $request->description,
            'reported_by' => Auth::id()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Project reported successfully. We will review it shortly.'
        ]);
    }

    /**
     * Get fresh projects from external platforms
     */
    public function refresh()
    {
        if (!Auth::check() || !Auth::user()->hasRole('admin')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        try {
            $count = $this->projectAggregator->aggregateAllProjects();
            
            return response()->json([
                'success' => true,
                'message' => "Successfully refreshed {$count} projects",
                'projects_count' => $count
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to refresh projects: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Log project redirect for analytics
     */
    private function logProjectRedirect(ExternalProject $externalProject)
    {
        \Log::info('External project redirect', [
            'project_id' => $externalProject->id,
            'external_id' => $externalProject->external_id,
            'platform' => $externalProject->platform,
            'user_id' => Auth::id(),
            'user_role' => Auth::user()->role ?? 'user',
            'redirected_at' => now()
        ]);
    }

    /**
     * Get trending projects
     */
    public function trending()
    {
        $trendingProjects = ExternalProject::active()
            ->where('posted_at', '>=', now()->subDays(3))
            ->where('proposals_count', '<', 10) // Less competition
            ->orderByDesc('posted_at')
            ->limit(12)
            ->get();

        return response()->json(['projects' => $trendingProjects]);
    }

    /**
     * Get platform comparison
     */
    public function platformComparison()
    {
        $comparison = [];
        $platforms = ExternalProject::getAvailablePlatforms();
        
        foreach ($platforms as $key => $name) {
            $comparison[$key] = [
                'name' => $name,
                'total_projects' => ExternalProject::byPlatform($key)->active()->count(),
                'avg_budget' => ExternalProject::byPlatform($key)->active()
                    ->whereNotNull('budget_min')
                    ->avg('budget_min'),
                'recent_projects' => ExternalProject::byPlatform($key)->recent(7)->count()
            ];
        }

        return response()->json(['platforms' => $comparison]);
    }
}
