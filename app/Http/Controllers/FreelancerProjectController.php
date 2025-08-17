<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\FreelancerApplication;
use App\Project;
use App\ProjectApplication;
use App\ProjectMilestone;
use App\ProjectMessage;
use App\ProjectUpdate;

class FreelancerProjectController extends Controller
{
    /**
     * Show freelancer's project overview (applied and assigned projects)
     */
    public function index()
    {
        $freelancer = session('freelancer_user');
        
        // Get applied projects
        $appliedProjects = ProjectApplication::where('freelancer_id', $freelancer->id)
                                           ->with(['project.client'])
                                           ->orderBy('created_at', 'desc')
                                           ->get();

        // Get assigned projects
        $assignedProjects = Project::where('assigned_freelancer_id', $freelancer->id)
                                  ->with(['client', 'milestones'])
                                  ->orderBy('assigned_at', 'desc')
                                  ->get();

        // Get stats
        $stats = [
            'applied_projects' => $appliedProjects->count(),
            'active_projects' => $assignedProjects->where('status', 'in_progress')->count(),
            'completed_projects' => $assignedProjects->where('status', 'completed')->count(),
            'pending_applications' => $appliedProjects->where('status', 'pending')->count(),
        ];

        return view('freelancer.projects.index', compact('appliedProjects', 'assignedProjects', 'stats'));
    }

    /**
     * Browse available projects
     */
    public function browse(Request $request)
    {
        $freelancer = session('freelancer_user');
        
        $query = Project::where('status', 'open')
                       ->with(['client', 'applications']);

        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }

        // Filter by budget range
        if ($request->has('budget_min') && $request->budget_min) {
            $query->where(function($q) use ($request) {
                $q->where('fixed_budget', '>=', $request->budget_min)
                  ->orWhere('budget_min', '>=', $request->budget_min);
            });
        }

        if ($request->has('budget_max') && $request->budget_max) {
            $query->where(function($q) use ($request) {
                $q->where('fixed_budget', '<=', $request->budget_max)
                  ->orWhere('budget_max', '<=', $request->budget_max);
            });
        }

        // Filter by experience level
        if ($request->has('experience_level') && $request->experience_level) {
            $query->where('experience_level', $request->experience_level);
        }

        // Search by title or skills
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('skills_required', 'like', "%{$search}%");
            });
        }

        $projects = $query->orderBy('created_at', 'desc')->paginate(10);

        // Get categories for filter
        $categories = Project::distinct()->pluck('category')->filter();

        // Check which projects the freelancer has already applied to
        $appliedProjectIds = ProjectApplication::where('freelancer_id', $freelancer->id)
                                             ->pluck('project_id')
                                             ->toArray();

        return view('freelancer.projects.browse', compact('projects', 'categories', 'appliedProjectIds'));
    }

    /**
     * Show project details
     */
    public function show($id)
    {
        $freelancer = session('freelancer_user');
        
        $project = Project::with(['client', 'applications'])
                         ->findOrFail($id);

        // Check if freelancer has applied
        $hasApplied = ProjectApplication::where('project_id', $project->id)
                                      ->where('freelancer_id', $freelancer->id)
                                      ->exists();

        $application = null;
        if ($hasApplied) {
            $application = ProjectApplication::where('project_id', $project->id)
                                           ->where('freelancer_id', $freelancer->id)
                                           ->first();
        }

        return view('freelancer.projects.show', compact('project', 'hasApplied', 'application'));
    }

    /**
     * Apply to a project
     */
    public function apply(Request $request, $id)
    {
        $freelancer = session('freelancer_user');
        
        $project = Project::where('status', 'open')->findOrFail($id);

        // Check if already applied
        $existingApplication = ProjectApplication::where('project_id', $project->id)
                                               ->where('freelancer_id', $freelancer->id)
                                               ->first();

        if ($existingApplication) {
            return redirect()->back()->with('error', 'You have already applied to this project.');
        }

        $request->validate([
            'cover_letter' => 'required|string|min:50',
            'proposed_budget' => 'required|numeric|min:0',
            'proposed_duration' => 'required|string',
        ]);

        ProjectApplication::create([
            'project_id' => $project->id,
            'freelancer_id' => $freelancer->id,
            'cover_letter' => $request->cover_letter,
            'proposed_budget' => $request->proposed_budget,
            'proposed_duration' => $request->proposed_duration,
        ]);

        return redirect()->route('freelancer.projects.show', $project->id)
                        ->with('success', 'Application submitted successfully!');
    }

    /**
     * Show project workspace (for assigned projects)
     */
    public function workspace($id)
    {
        $freelancer = session('freelancer_user');
        
        $project = Project::where('assigned_freelancer_id', $freelancer->id)
                         ->with(['client', 'milestones', 'messages.sender', 'updates'])
                         ->findOrFail($id);

        $milestones = $project->milestones()->orderBy('order')->get();
        $messages = $project->messages()->with('sender')->orderBy('created_at', 'asc')->get();
        $updates = $project->updates()->orderBy('date', 'desc')->limit(10)->get();

        return view('freelancer.projects.workspace', compact('project', 'milestones', 'messages', 'updates'));
    }

    /**
     * Submit daily update
     */
    public function submitUpdate(Request $request, $id)
    {
        $freelancer = session('freelancer_user');
        
        $project = Project::where('assigned_freelancer_id', $freelancer->id)->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'hours_worked' => 'nullable|numeric|min:0|max:24',
            'milestone_id' => 'nullable|exists:project_milestones,id',
            'date' => 'required|date',
        ]);

        // Check if update for this date already exists
        $existingUpdate = ProjectUpdate::where('project_id', $project->id)
                                     ->where('freelancer_id', $freelancer->id)
                                     ->where('date', $request->date)
                                     ->first();

        if ($existingUpdate) {
            return redirect()->back()->with('error', 'Update for this date already exists.');
        }

        ProjectUpdate::create([
            'project_id' => $project->id,
            'freelancer_id' => $freelancer->id,
            'title' => $request->title,
            'description' => $request->description,
            'hours_worked' => $request->hours_worked,
            'milestone_id' => $request->milestone_id,
            'date' => $request->date,
        ]);

        return redirect()->back()->with('success', 'Update submitted successfully!');
    }

    /**
     * Send message to client
     */
    public function sendMessage(Request $request, $id)
    {
        $freelancer = session('freelancer_user');
        
        $project = Project::where('assigned_freelancer_id', $freelancer->id)->findOrFail($id);

        $request->validate([
            'message' => 'required|string',
        ]);

        ProjectMessage::create([
            'project_id' => $project->id,
            'sender_type' => 'App\\FreelancerApplication',
            'sender_id' => $freelancer->id,
            'message' => $request->message,
        ]);

        return redirect()->back()->with('success', 'Message sent successfully!');
    }

    /**
     * Mark project as completed
     */
    public function markCompleted(Request $request, $id)
    {
        $freelancer = session('freelancer_user');
        
        $project = Project::where('assigned_freelancer_id', $freelancer->id)
                         ->where('status', 'in_progress')
                         ->findOrFail($id);

        $request->validate([
            'completion_notes' => 'nullable|string',
        ]);

        $project->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        // Send completion message
        ProjectMessage::create([
            'project_id' => $project->id,
            'sender_type' => 'App\\FreelancerApplication',
            'sender_id' => $freelancer->id,
            'message' => 'Project has been marked as completed. ' . ($request->completion_notes ? 'Notes: ' . $request->completion_notes : ''),
        ]);

        return redirect()->route('freelancer.projects')
                        ->with('success', 'Project marked as completed successfully!');
    }
}
