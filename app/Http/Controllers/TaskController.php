<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use App\Models\ActivityLog;

class TaskController extends Controller
{
    public function index(Project $project)
    {
        $project->load(['tasks.assignee', 'tasks.creator']);
        $users = User::all();
        return view('tasks.index', compact('project', 'users'));
    }

    public function store(Request $request, Project $project)
    {
        $v = $request->validate(['title' => 'required|max:255', 'description' => 'nullable', 'priority' => 'required', 'assigned_to' => 'nullable|exists:users,id', 'due_date' => 'nullable|date']);
        $v['project_id'] = $project->id;
        $v['created_by'] = auth()->id();
        Task::create($v);
        ActivityLog::log($project->id, 'task_created', 'Creó tarea: ' . $v['title'], '📋');
        return back()->with('success', 'Tarea creada.');
    }

    public function updateStatus(Request $request, Task $task)
    {
        $request->validate(['status' => 'required|in:Por hacer,En progreso,Revisión,Completado']);
        $task->update(['status' => $request->status]);
        ActivityLog::log($task->project_id, 'task_moved', 'Movió tarea "' . $task->title . '" a ' . $request->status, '🔄');
        return back()->with('success', 'Tarea actualizada.');
    }

    public function destroy(Task $task)
    {
        ActivityLog::log($task->project_id, 'task_deleted', 'Eliminó tarea: ' . $task->title, '🗑');
        $task->delete();
        return back()->with('success', 'Tarea eliminada.');
    }
}
