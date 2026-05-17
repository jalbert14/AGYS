<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;
use App\Models\Project;
use App\Models\ActivityLog;

class NoteController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $v = $request->validate(['title' => 'required|max:255', 'content' => 'required']);
        $v['project_id'] = $project->id;
        $v['user_id'] = auth()->id();
        Note::create($v);
        ActivityLog::log($project->id, 'note_created', 'Creó nota: ' . $v['title'], '📝');
        return back()->with('success', 'Nota guardada.');
    }

    public function destroy(Note $note)
    {
        ActivityLog::log($note->project_id, 'note_deleted', 'Eliminó nota: ' . $note->title, '🗑');
        $note->delete();
        return back()->with('success', 'Nota eliminada.');
    }
}
