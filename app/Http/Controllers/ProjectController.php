<?php

namespace App\Http\Controllers;

use App\Project;
use App\ProjectMilestone;
use App\ProjectFile;
use App\ProjectMessage;
use App\Client;
use App\Models\Freelancer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ProjectController extends Controller
{
    /**
     * Display a listing of projects
     */
    public function index(Request $request)
    {
        $query = Project::with(['client', 'assignedFreelancer', 'milestones']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $projects = $query->orderBy('created_at', 'desc')->paginate(15);

        if ($request->expectsJson()) {
            return response()->json($projects);
        }

        return view('admin.projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new project
     */
    public function create()
    {
        $clients = Client::where('status', 'approved')->get();
        $freelancers = Freelancer::where('status', 'approved')->get();
        
        return view('admin.projects.create', compact('clients', 'freelancers'));
    }

    /**
     * Store a newly created project
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'client_id' => 'required|exists:client_applications,id',
            'budget_min' => 'nullable|numeric|min:0',
            'budget_max' => 'nullable|numeric|min:0',
            'budget_type' => 'required|in:fixed,hourly',
            'deadline' => 'nullable|date|after:today',
            'priority' => 'required|in:low,medium,high,urgent',
            'skills_required' => 'nullable|array',
            'requirements' => 'nullable|string',
        ]);

        $project = Project::create([
            'title' => $request->title,
            'description' => $request->description,
            'client_id' => $request->client_id,
            'budget_min' => $request->budget_min,
            'budget_max' => $request->budget_max,
            'budget_type' => $request->budget_type,
            'deadline' => $request->deadline,
            'priority' => $request->priority,
            'skills_required' => $request->skills_required,
            'requirements' => $request->requirements,
            'status' => 'open',
            'is_active' => true
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Project created successfully',
                'project' => $project->load(['client', 'assignedFreelancer'])
            ], 201);
        }

        return redirect()->route('admin.projects.show', $project)
                         ->with('success', 'Project created successfully');
    }

    /**
     * Display the specified project
     */
    public function show($id)
    {
        $project = Project::with([
            'client', 
            'assignedFreelancer', 
            'milestones.files', 
            'messages', 
            'files',
            'applications.freelancer'
        ])->findOrFail($id);

        return view('admin.projects.show', compact('project'));
    }

    /**
     * Show the form for editing the project
     */
    public function edit($id)
    {
        $project = Project::findOrFail($id);
        $clients = Client::where('status', 'approved')->get();
        $freelancers = Freelancer::where('status', 'approved')->get();
        
        return view('admin.projects.edit', compact('project', 'clients', 'freelancers'));
    }

    /**
     * Update the specified project
     */
    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'budget_min' => 'nullable|numeric|min:0',
            'budget_max' => 'nullable|numeric|min:0',
            'budget_type' => 'required|in:fixed,hourly',
            'deadline' => 'nullable|date',
            'priority' => 'required|in:low,medium,high,urgent',
            'skills_required' => 'nullable|array',
            'requirements' => 'nullable|string',
            'status' => 'required|in:draft,open,assigned,in_progress,completed,cancelled',
        ]);

        $oldStatus = $project->status;

        $project->update($request->only([
            'title', 'description', 'budget_min', 'budget_max', 'budget_type',
            'deadline', 'priority', 'skills_required', 'requirements', 'status'
        ]));

        // Log status change
        if ($oldStatus !== $request->status) {
            $this->logStatusChange($project, $oldStatus, $request->status);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Project updated successfully',
                'project' => $project->fresh()->load(['client', 'assignedFreelancer'])
            ]);
        }

        return redirect()->route('admin.projects.show', $project)
                         ->with('success', 'Project updated successfully');
    }

    /**
     * Assign project to freelancer
     */
    public function assign(Request $request, $id)
    {
        $project = Project::findOrFail($id);
        
        $request->validate([
            'freelancer_id' => 'required|exists:freelancer_applications,id'
        ]);

        $project->assignTo($request->freelancer_id);

        // Create system message
        $this->createSystemMessage($project, 'Project has been assigned to a freelancer.');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Project assigned successfully',
                'project' => $project->fresh()->load(['assignedFreelancer'])
            ]);
        }

        return redirect()->route('admin.projects.show', $project)
                         ->with('success', 'Project assigned successfully');
    }

    /**
     * Start project
     */
    public function start($id)
    {
        $project = Project::findOrFail($id);
        
        if ($project->status !== 'assigned') {
            return response()->json(['error' => 'Project must be assigned before starting'], 400);
        }

        $project->startProject();
        $this->createSystemMessage($project, 'Project has been started.');

        return response()->json([
            'message' => 'Project started successfully',
            'project' => $project->fresh()
        ]);
    }

    /**
     * Complete project
     */
    public function complete($id)
    {
        $project = Project::findOrFail($id);
        
        if ($project->status !== 'in_progress') {
            return response()->json(['error' => 'Project must be in progress to complete'], 400);
        }

        $project->completeProject();
        $this->createSystemMessage($project, 'Project has been completed.');

        return response()->json([
            'message' => 'Project completed successfully',
            'project' => $project->fresh()
        ]);
    }

    /**
     * Cancel project
     */
    public function cancel(Request $request, $id)
    {
        $project = Project::findOrFail($id);
        
        $request->validate([
            'cancellation_reason' => 'required|string|max:500'
        ]);

        $project->update(['status' => 'cancelled']);
        
        $this->createSystemMessage(
            $project, 
            'Project has been cancelled. Reason: ' . $request->cancellation_reason
        );

        return response()->json([
            'message' => 'Project cancelled successfully',
            'project' => $project->fresh()
        ]);
    }

    /**
     * Get project statistics
     */
    public function statistics(Request $request)
    {
        $period = $request->get('period', '30'); // days

        $stats = [
            'total_projects' => Project::count(),
            'open_projects' => Project::where('status', 'open')->count(),
            'in_progress_projects' => Project::where('status', 'in_progress')->count(),
            'completed_projects' => Project::where('status', 'completed')->count(),
            'cancelled_projects' => Project::where('status', 'cancelled')->count(),
            'overdue_projects' => Project::where('deadline', '<', now())
                                        ->whereNotIn('status', ['completed', 'cancelled'])
                                        ->count(),
        ];

        // Recent projects (last $period days)
        $recentStats = [
            'created' => Project::where('created_at', '>=', now()->subDays($period))->count(),
            'completed' => Project::where('completed_at', '>=', now()->subDays($period))->count(),
            'cancelled' => Project::where('status', 'cancelled')
                                 ->where('updated_at', '>=', now()->subDays($period))
                                 ->count(),
        ];

        // Priority distribution
        $priorityStats = Project::selectRaw('priority, COUNT(*) as count')
                               ->groupBy('priority')
                               ->pluck('count', 'priority');

        // Budget statistics
        $budgetStats = [
            'total_value' => Project::sum('total_amount'),
            'paid_amount' => Project::sum('paid_amount'),
            'remaining_amount' => Project::sum('remaining_amount'),
            'average_budget' => Project::where('budget_min', '>', 0)->avg('budget_min'),
        ];

        return response()->json([
            'stats' => $stats,
            'recent_stats' => $recentStats,
            'priority_stats' => $priorityStats,
            'budget_stats' => $budgetStats,
        ]);
    }

    /**
     * Export projects to CSV
     */
    public function export(Request $request)
    {
        $query = Project::with(['client', 'assignedFreelancer']);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $projects = $query->get();

        $filename = 'projects_export_' . now()->format('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($projects) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, [
                'ID', 'Title', 'Client', 'Freelancer', 'Status', 'Priority',
                'Budget Min', 'Budget Max', 'Budget Type', 'Total Amount',
                'Paid Amount', 'Remaining Amount', 'Deadline', 'Created At',
                'Started At', 'Completed At'
            ]);

            // Data
            foreach ($projects as $project) {
                fputcsv($file, [
                    $project->id,
                    $project->title,
                    $project->client->name ?? '',
                    $project->assignedFreelancer->name ?? '',
                    $project->status,
                    $project->priority,
                    $project->budget_min,
                    $project->budget_max,
                    $project->budget_type,
                    $project->total_amount,
                    $project->paid_amount,
                    $project->remaining_amount,
                    $project->deadline ? $project->deadline->format('Y-m-d') : '',
                    $project->created_at->format('Y-m-d H:i:s'),
                    $project->started_at ? $project->started_at->format('Y-m-d H:i:s') : '',
                    $project->completed_at ? $project->completed_at->format('Y-m-d H:i:s') : '',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Create a system message for project
     */
    private function createSystemMessage($project, $message)
    {
        ProjectMessage::create([
            'project_id' => $project->id,
            'sender_type' => 'admin',
            'sender_id' => auth()->id(),
            'message' => $message,
            'message_type' => 'system',
            'is_read' => false
        ]);
    }

    /**
     * Log status change
     */
    private function logStatusChange($project, $oldStatus, $newStatus)
    {
        // You can implement OrderStatusLog here if needed
        // For now, just create a system message
        $message = "Project status changed from '{$oldStatus}' to '{$newStatus}'";
        $this->createSystemMessage($project, $message);
    }

    /**
     * Remove the specified project
     */
    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        
        // Only allow deletion of draft or cancelled projects
        if (!in_array($project->status, ['draft', 'cancelled'])) {
            return response()->json(['error' => 'Cannot delete active projects'], 400);
        }

        $project->delete();

        return response()->json(['message' => 'Project deleted successfully']);
    }
}
