<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\ClientApplication;
use App\Project;
use App\ProjectApplication;
use App\ProjectMilestone;
use App\ProjectMessage;
use App\ProjectUpdate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ClientController extends Controller
{
    /**
     * Show the client dashboard
     */
    public function dashboard()
    {
        $client = session('client_user');
        
        // Refresh client data from database
        $client = ClientApplication::find($client->id);
        session(['client_user' => $client]);

        // Get dashboard stats
        $stats = [
            'total_projects' => Project::where('client_id', $client->id)->count(),
            'active_projects' => Project::where('client_id', $client->id)->where('status', 'in_progress')->count(),
            'pending_applications' => ProjectApplication::whereHas('project', function($query) use ($client) {
                $query->where('client_id', $client->id);
            })->where('status', 'pending')->count(),
            'completed_projects' => Project::where('client_id', $client->id)->where('status', 'completed')->count(),
        ];

        // Get recent projects
        $recentProjects = Project::where('client_id', $client->id)
                                ->with(['applications', 'assignedFreelancer'])
                                ->orderBy('created_at', 'desc')
                                ->limit(5)
                                ->get();

        // Get pending applications
        $pendingApplications = ProjectApplication::whereHas('project', function($query) use ($client) {
            $query->where('client_id', $client->id);
        })->where('status', 'pending')
          ->with(['project', 'freelancer'])
          ->orderBy('created_at', 'desc')
          ->limit(5)
          ->get();

        return view('client.dashboard', compact('client', 'stats', 'recentProjects', 'pendingApplications'));
    }

    /**
     * Show all client projects
     */
    public function projects(Request $request)
    {
        $client = session('client_user');
        
        $query = Project::where('client_id', $client->id)->with(['assignedFreelancer', 'applications']);
        
        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        $projects = $query->orderBy('created_at', 'desc')->paginate(10);
        
        return view('client.projects.index', compact('projects'));
    }

    /**
     * Show form to create new project
     */
    public function createProject()
    {
        return view('client.projects.create');
    }

    /**
     * Store a new project
     */
    public function storeProject(Request $request)
    {
        $client = session('client_user');

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string',
            'budget_type' => 'required|in:fixed,hourly',
            'fixed_budget' => 'required_if:budget_type,fixed|nullable|numeric|min:0',
            'budget_min' => 'required_if:budget_type,hourly|nullable|numeric|min:0',
            'budget_max' => 'required_if:budget_type,hourly|nullable|numeric|min:0',
            'duration' => 'required|string',
            'experience_level' => 'required|in:beginner,intermediate,expert',
            'skills_required' => 'required|array|min:1',
            'deadline' => 'nullable|date|after:today',
        ]);

        $projectData = $request->except(['skills_required']);
        $projectData['client_id'] = $client->id;
        $projectData['skills_required'] = $request->skills_required;

        $project = Project::create($projectData);

        return redirect()->route('client.projects')
                         ->with('success', 'Project posted successfully!');
    }

    /**
     * Show project details and applications
     */
    public function showProject($id)
    {
        $client = session('client_user');
        
        $project = Project::where('client_id', $client->id)
                         ->with(['applications.freelancer', 'assignedFreelancer', 'milestones', 'messages.sender', 'updates'])
                         ->findOrFail($id);

        $applications = $project->applications()->with('freelancer')->orderBy('created_at', 'desc')->get();

        return view('client.projects.show', compact('project', 'applications'));
    }

    /**
     * Review application (accept/reject)
     */
    public function reviewApplication(Request $request, $projectId, $applicationId)
    {
        $client = session('client_user');
        
        $project = Project::where('client_id', $client->id)->findOrFail($projectId);
        $application = ProjectApplication::where('project_id', $project->id)->findOrFail($applicationId);

        $request->validate([
            'action' => 'required|in:accept,reject'
        ]);

        $application->update([
            'status' => $request->action === 'accept' ? 'accepted' : 'rejected',
            'reviewed_at' => now()
        ]);

        if ($request->action === 'accept') {
            // Assign project to freelancer
            $project->update([
                'assigned_freelancer_id' => $application->freelancer_id,
                'assigned_at' => now(),
                'status' => 'in_progress'
            ]);

            // Reject all other applications
            ProjectApplication::where('project_id', $project->id)
                              ->where('id', '!=', $applicationId)
                              ->update(['status' => 'rejected', 'reviewed_at' => now()]);
        }

        return redirect()->back()
                         ->with('success', 'Application ' . ($request->action === 'accept' ? 'accepted' : 'rejected') . ' successfully!');
    }

    /**
     * Manage project milestones
     */
    public function projectMilestones($id)
    {
        $client = session('client_user');
        
        $project = Project::where('client_id', $client->id)->findOrFail($id);
        $milestones = $project->milestones()->orderBy('order')->get();

        return view('client.projects.milestones', compact('project', 'milestones'));
    }

    /**
     * Store new milestone
     */
    public function storeMilestone(Request $request, $projectId)
    {
        $client = session('client_user');
        
        $project = Project::where('client_id', $client->id)->findOrFail($projectId);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date|after:today',
            'amount' => 'nullable|numeric|min:0',
        ]);

        $milestoneData = $request->all();
        $milestoneData['project_id'] = $project->id;
        $milestoneData['order'] = $project->milestones()->count() + 1;

        ProjectMilestone::create($milestoneData);

        return redirect()->back()
                         ->with('success', 'Milestone created successfully!');
    }

    /**
     * Send message to freelancer
     */
    public function sendMessage(Request $request, $projectId)
    {
        $client = session('client_user');
        
        $project = Project::where('client_id', $client->id)->findOrFail($projectId);

        $request->validate([
            'message' => 'required|string',
        ]);

        ProjectMessage::create([
            'project_id' => $project->id,
            'sender_type' => 'App\\ClientApplication',
            'sender_id' => $client->id,
            'message' => $request->message,
        ]);

        return redirect()->back()
                         ->with('success', 'Message sent successfully!');
    }

    /**
     * Show client profile
     */
    public function profile()
    {
        $client = session('client_user');
        
        // Refresh client data from database
        $client = ClientApplication::find($client->id);
        session(['client_user' => $client]);

        return view('client.profile', compact('client'));
    }

    /**
     * Update client profile
     */
    public function updateProfile(Request $request)
    {
        $client = session('client_user');
        $clientModel = ClientApplication::find($client->id);

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string',
            'company_name' => 'nullable|string|max:255',
            'industry' => 'nullable|string|max:255',
            'project_description' => 'nullable|string',
            'budget_range' => 'nullable|string',
            'timeline' => 'nullable|string',
            'region' => 'nullable|string',
            'website' => 'nullable|url',
            'linkedin' => 'nullable|string',
        ]);

        $data = $request->except(['email']);

        $clientModel->update($data);
        
        // Update session data
        session(['client_user' => $clientModel->fresh()]);

        return redirect()->route('client.profile')
                         ->with('success', 'Profile updated successfully!');
    }

    /**
     * Logout the client
     */
    public function logout()
    {
        session()->forget('client_user');
        return redirect()->route('client.login')
                         ->with('success', 'Logged out successfully!');
    }
}
