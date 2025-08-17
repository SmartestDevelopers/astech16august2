<?php

namespace App\Http\Controllers;

use App\Project;
use App\ProjectMilestone;
use App\ProjectMessage;
use Illuminate\Http\Request;

class ProjectMilestoneController extends Controller
{
    /**
     * Display milestones for a project
     */
    public function index($projectId)
    {
        $project = Project::with('milestones.files')->findOrFail($projectId);
        
        return response()->json([
            'project' => $project,
            'milestones' => $project->milestones
        ]);
    }

    /**
     * Store a new milestone
     */
    public function store(Request $request, $projectId)
    {
        $project = Project::findOrFail($projectId);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date|after:today',
            'deliverables' => 'nullable|string',
            'order' => 'nullable|integer|min:0'
        ]);

        $milestone = $project->milestones()->create([
            'title' => $request->title,
            'description' => $request->description,
            'amount' => $request->amount,
            'due_date' => $request->due_date,
            'deliverables' => $request->deliverables,
            'status' => 'pending',
            'order' => $request->order ?? ($project->milestones()->max('order') + 1)
        ]);

        // Update project total amount
        $project->update([
            'total_amount' => $project->milestones()->sum('amount'),
            'remaining_amount' => $project->milestones()->sum('amount') - $project->paid_amount
        ]);

        // Create system message
        ProjectMessage::create([
            'project_id' => $project->id,
            'sender_type' => 'admin',
            'sender_id' => auth()->id(),
            'message' => "New milestone '{$milestone->title}' has been created.",
            'message_type' => 'milestone_update',
            'is_read' => false
        ]);

        return response()->json([
            'message' => 'Milestone created successfully',
            'milestone' => $milestone->fresh()
        ], 201);
    }

    /**
     * Display the specified milestone
     */
    public function show($projectId, $milestoneId)
    {
        $project = Project::findOrFail($projectId);
        $milestone = $project->milestones()->with('files')->findOrFail($milestoneId);

        return response()->json([
            'project' => $project,
            'milestone' => $milestone
        ]);
    }

    /**
     * Update the specified milestone
     */
    public function update(Request $request, $projectId, $milestoneId)
    {
        $project = Project::findOrFail($projectId);
        $milestone = $project->milestones()->findOrFail($milestoneId);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
            'deliverables' => 'nullable|string',
            'status' => 'in:pending,in_progress,completed,overdue',
            'client_feedback' => 'nullable|string',
            'client_rating' => 'nullable|integer|min:1|max:5',
            'order' => 'nullable|integer|min:0'
        ]);

        $oldStatus = $milestone->status;

        $milestone->update($request->only([
            'title', 'description', 'amount', 'due_date', 'deliverables', 
            'status', 'client_feedback', 'client_rating', 'order'
        ]));

        // Update timestamps based on status changes
        if ($oldStatus !== $request->status) {
            switch ($request->status) {
                case 'in_progress':
                    $milestone->update(['started_at' => now()]);
                    break;
                case 'completed':
                    $milestone->update(['completed_at' => now()]);
                    break;
            }

            // Create system message for status change
            ProjectMessage::create([
                'project_id' => $project->id,
                'sender_type' => 'admin',
                'sender_id' => auth()->id(),
                'message' => "Milestone '{$milestone->title}' status changed from '{$oldStatus}' to '{$request->status}'.",
                'message_type' => 'milestone_update',
                'is_read' => false
            ]);
        }

        // Update project total amount
        $project->update([
            'total_amount' => $project->milestones()->sum('amount'),
            'remaining_amount' => $project->milestones()->sum('amount') - $project->paid_amount
        ]);

        return response()->json([
            'message' => 'Milestone updated successfully',
            'milestone' => $milestone->fresh()
        ]);
    }

    /**
     * Mark milestone as started
     */
    public function start($projectId, $milestoneId)
    {
        $project = Project::findOrFail($projectId);
        $milestone = $project->milestones()->findOrFail($milestoneId);

        if ($milestone->status !== 'pending') {
            return response()->json(['error' => 'Only pending milestones can be started'], 400);
        }

        $milestone->update([
            'status' => 'in_progress',
            'started_at' => now()
        ]);

        // Create system message
        ProjectMessage::create([
            'project_id' => $project->id,
            'sender_type' => 'admin',
            'sender_id' => auth()->id(),
            'message' => "Milestone '{$milestone->title}' has been started.",
            'message_type' => 'milestone_update',
            'is_read' => false
        ]);

        return response()->json([
            'message' => 'Milestone started successfully',
            'milestone' => $milestone->fresh()
        ]);
    }

    /**
     * Mark milestone as completed
     */
    public function complete($projectId, $milestoneId)
    {
        $project = Project::findOrFail($projectId);
        $milestone = $project->milestones()->findOrFail($milestoneId);

        if ($milestone->status === 'completed') {
            return response()->json(['error' => 'Milestone is already completed'], 400);
        }

        $milestone->update([
            'status' => 'completed',
            'completed_at' => now()
        ]);

        // Update project paid amount
        $project->update([
            'paid_amount' => $project->paid_amount + $milestone->amount,
            'remaining_amount' => $project->remaining_amount - $milestone->amount
        ]);

        // Create system message
        ProjectMessage::create([
            'project_id' => $project->id,
            'sender_type' => 'admin',
            'sender_id' => auth()->id(),
            'message' => "Milestone '{$milestone->title}' has been completed.",
            'message_type' => 'milestone_update',
            'is_read' => false
        ]);

        // Check if all milestones are completed
        $allCompleted = $project->milestones()->where('status', '!=', 'completed')->count() === 0;
        if ($allCompleted && $project->status !== 'completed') {
            $project->update([
                'status' => 'completed',
                'completed_at' => now()
            ]);

            ProjectMessage::create([
                'project_id' => $project->id,
                'sender_type' => 'admin',
                'sender_id' => auth()->id(),
                'message' => 'All milestones completed. Project has been marked as completed.',
                'message_type' => 'system',
                'is_read' => false
            ]);
        }

        return response()->json([
            'message' => 'Milestone completed successfully',
            'milestone' => $milestone->fresh(),
            'project_completed' => $allCompleted
        ]);
    }

    /**
     * Approve milestone (client action)
     */
    public function approve(Request $request, $projectId, $milestoneId)
    {
        $project = Project::findOrFail($projectId);
        $milestone = $project->milestones()->findOrFail($milestoneId);

        if ($milestone->status !== 'completed') {
            return response()->json(['error' => 'Only completed milestones can be approved'], 400);
        }

        $request->validate([
            'client_feedback' => 'nullable|string|max:1000',
            'client_rating' => 'nullable|integer|min:1|max:5'
        ]);

        $milestone->update([
            'approved_at' => now(),
            'client_feedback' => $request->client_feedback,
            'client_rating' => $request->client_rating
        ]);

        // Create system message
        $message = "Milestone '{$milestone->title}' has been approved by client.";
        if ($request->client_feedback) {
            $message .= " Feedback: " . $request->client_feedback;
        }

        ProjectMessage::create([
            'project_id' => $project->id,
            'sender_type' => 'client',
            'sender_id' => $project->client_id,
            'message' => $message,
            'message_type' => 'milestone_update',
            'is_read' => false
        ]);

        return response()->json([
            'message' => 'Milestone approved successfully',
            'milestone' => $milestone->fresh()
        ]);
    }

    /**
     * Reorder milestones
     */
    public function reorder(Request $request, $projectId)
    {
        $project = Project::findOrFail($projectId);

        $request->validate([
            'milestones' => 'required|array',
            'milestones.*.id' => 'required|exists:project_milestones,id',
            'milestones.*.order' => 'required|integer|min:0'
        ]);

        foreach ($request->milestones as $milestoneData) {
            $project->milestones()
                   ->where('id', $milestoneData['id'])
                   ->update(['order' => $milestoneData['order']]);
        }

        return response()->json([
            'message' => 'Milestones reordered successfully',
            'milestones' => $project->fresh()->milestones
        ]);
    }

    /**
     * Delete a milestone
     */
    public function destroy($projectId, $milestoneId)
    {
        $project = Project::findOrFail($projectId);
        $milestone = $project->milestones()->findOrFail($milestoneId);

        // Only allow deletion of pending milestones
        if ($milestone->status !== 'pending') {
            return response()->json(['error' => 'Cannot delete non-pending milestones'], 400);
        }

        $milestoneTitle = $milestone->title;
        $milestone->delete();

        // Update project total amount
        $project->update([
            'total_amount' => $project->milestones()->sum('amount'),
            'remaining_amount' => $project->milestones()->sum('amount') - $project->paid_amount
        ]);

        // Create system message
        ProjectMessage::create([
            'project_id' => $project->id,
            'sender_type' => 'admin',
            'sender_id' => auth()->id(),
            'message' => "Milestone '{$milestoneTitle}' has been deleted.",
            'message_type' => 'milestone_update',
            'is_read' => false
        ]);

        return response()->json(['message' => 'Milestone deleted successfully']);
    }
}
