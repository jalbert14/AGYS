<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meeting;
use App\Models\Attendance;
use App\Models\Project;

class MeetingController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $request->validate([
            'objective' => 'required|string|max:255',
            'date' => 'required|date',
            'agreements' => 'nullable|string',
            'observations' => 'nullable|string',
            'participants' => 'nullable|string',
        ]);

        $meeting = Meeting::create([
            'project_id' => $project->id,
            'objective' => $request->objective,
            'date' => $request->date,
            'agreements' => $request->agreements,
            'observations' => $request->observations,
        ]);

        // Registrar asistentes separados por coma
        if ($request->filled('participants')) {
            $names = array_map('trim', explode(',', $request->participants));
            foreach ($names as $name) {
                if ($name) {
                    Attendance::create([
                        'meeting_id' => $meeting->id,
                        'participant_name' => $name,
                        'attended' => true,
                    ]);
                }
            }
        }

        return back()->with('success', 'Minuta registrada exitosamente.');
    }

    public function destroy(Meeting $meeting)
    {
        $project = $meeting->project;
        if ($project->user_id !== auth()->id() && auth()->user()->role !== 'coordinador') {
            return back()->with('error', 'No tienes permisos.');
        }
        $meeting->delete();
        return back()->with('success', 'Minuta eliminada.');
    }
}
