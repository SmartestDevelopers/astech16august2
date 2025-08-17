<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectFileController extends Controller
{
    public function index($projectId)
    {
        return response()->json(['message' => 'Project files index - not implemented yet']);
    }

    public function store(Request $request, $projectId)
    {
        return response()->json(['message' => 'Project file store - not implemented yet']);
    }

    public function show($projectId, $fileId)
    {
        return response()->json(['message' => 'Project file show - not implemented yet']);
    }

    public function download($projectId, $fileId)
    {
        return response()->json(['message' => 'Project file download - not implemented yet']);
    }

    public function destroy($projectId, $fileId)
    {
        return response()->json(['message' => 'Project file destroy - not implemented yet']);
    }
}
