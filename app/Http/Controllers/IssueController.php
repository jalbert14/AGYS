<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Issue;
use App\Models\Project;
use App\Models\User;
use App\Models\ActivityLog;

class IssueController extends Controller
{
    public function index(Project $project)
    {
        $project->load(['issues.reporter', 'issues.assignee']);
        $users = User::all();
        return view('issues.index', compact('project', 'users'));
    }

    public function store(Request $request, Project $project)
    {
        $v = $request->validate(['title' => 'required|max:255', 'description' => 'nullable', 'type' => 'required', 'priority' => 'required', 'severity' => 'required', 'assigned_to' => 'nullable|exists:users,id']);
        $v['project_id'] = $project->id;
        $v['reported_by'] = auth()->id();
        Issue::create($v);
        ActivityLog::log($project->id, 'issue_created', 'Reportó incidencia: ' . $v['title'], '🐛');
        return back()->with('success', 'Incidencia registrada.');
    }

    public function updateStatus(Request $request, Issue $issue)
    {
        $request->validate(['status' => 'required|in:Abierto,En progreso,Resuelto,Cerrado']);
        $issue->update(['status' => $request->status]);
        ActivityLog::log($issue->project_id, 'issue_updated', 'Cambió incidencia "' . $issue->title . '" a ' . $request->status, '🔄');
        return back()->with('success', 'Incidencia actualizada.');
    }

    public function destroy(Issue $issue)
    {
        ActivityLog::log($issue->project_id, 'issue_deleted', 'Eliminó incidencia: ' . $issue->title, '🗑');
        $issue->delete();
        return back()->with('success', 'Incidencia eliminada.');
    }
}
