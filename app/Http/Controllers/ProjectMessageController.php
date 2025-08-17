<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectMessageController extends Controller
{
    public function index($projectId)
    {
        return response()->json(['messages' => []]);
    }

    public function store(Request $request, $projectId)
    {
        return response()->json(['success' => true]);
    }

    public function markAsRead($projectId, $messageId)
    {
        return response()->json(['success' => true]);
    }

    public function markAllAsRead($projectId)
    {
        return response()->json(['success' => true]);
    }
}
