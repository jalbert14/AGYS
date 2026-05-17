<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Phase;
use App\Models\ActivityLog;
use App\Models\User;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Project::with('user');
        if ($request->filled('search')) $query->where('name', 'like', '%'.$request->search.'%');
        if ($request->filled('type')) $query->where('type', $request->type);
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('phase_id')) $query->where('phase_id', $request->phase_id);
        if ($request->filled('user_id')) $query->where('user_id', $request->user_id);
        $projects = $query->latest()->get();
        $users = User::all();

        // Chart data
        $allProjects = Project::all();
        $charts = [
            'byPhase' => [
                $allProjects->where('phase_id', 1)->count(),
                $allProjects->where('phase_id', 2)->count(),
                $allProjects->where('phase_id', 3)->count(),
                $allProjects->where('phase_id', 4)->count(),
                $allProjects->where('phase_id', 5)->count(),
            ],
            'byStatus' => [
                $allProjects->where('status', 'En progreso')->count(),
                $allProjects->where('status', 'Cierre')->count(),
                $allProjects->where('status', 'Cerrado')->count(),
            ],
            'docsByStatus' => [
                \App\Models\Document::where('status', 'Aprobado')->count(),
                \App\Models\Document::where('status', 'Pendiente')->count(),
                \App\Models\Document::where('status', 'Rechazado')->count(),
            ],
            'tasksByStatus' => [
                \App\Models\Task::where('status', 'Por hacer')->count(),
                \App\Models\Task::where('status', 'En progreso')->count(),
                \App\Models\Task::where('status', 'Revisión')->count(),
                \App\Models\Task::where('status', 'Completado')->count(),
            ],
            'issuesByPriority' => [
                \App\Models\Issue::where('priority', 'Baja')->count(),
                \App\Models\Issue::where('priority', 'Media')->count(),
                \App\Models\Issue::where('priority', 'Alta')->count(),
                \App\Models\Issue::where('priority', 'Crítica')->count(),
            ],
            'byType' => [
                $allProjects->where('type', 'Interno')->count(),
                $allProjects->where('type', 'Externo')->count(),
            ],
        ];

        return view('projects.index', compact('projects', 'users', 'charts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:Interno,Externo',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $project = new Project($validated);
        $project->phase_id = 1; // Fase 1: Inicio
        $project->status = 'En progreso';

        // Asignar al creador
        $project->user_id = auth()->id();

        $project->save();
        ActivityLog::log($project->id, 'project_created', 'Creó el proyecto: ' . $project->name, '🚀');
        return redirect()->route('projects.show', $project->id)->with('success', 'Proyecto creado exitosamente en la Fase 1.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $project = Project::with(['user', 'phase', 'documents.uploader', 'documents.phase', 'meetings.attendances'])->findOrFail($id);
        $phases = Phase::all();
        return view('projects.show', compact('project', 'phases'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $project = Project::findOrFail($id);

        // Cerrar proyecto formalmente
        if ($request->has('close_project')) {
            if ($project->user_id !== auth()->id() && auth()->user()->role !== 'coordinador') {
                return back()->with('error', 'Solo el creador o la coordinadora pueden cerrar el proyecto.');
            }
            if ($project->phase_id < 5) {
                return back()->with('error', 'El proyecto debe estar en Fase 5 (Cierre) para poder cerrarlo.');
            }
            $project->status = 'Cerrado';
            $project->end_date = now()->toDateString();
            $project->save();
            return back()->with('success', '¡Proyecto cerrado exitosamente! El ciclo de vida ha finalizado.');
        }

        // Avanzar fase
        if ($request->has('advance_phase')) {
            if ($project->user_id !== auth()->id() && auth()->user()->role !== 'coordinador') {
                return back()->with('error', 'Solo el creador o la coordinadora pueden avanzar la fase.');
            }
            if ($project->phase_id < 5) {
                $project->phase_id += 1;
                if ($project->phase_id == 5) $project->status = 'Cierre';
                $project->save();
                return back()->with('success', 'Proyecto avanzado a la siguiente fase.');
            }
            return back()->with('error', 'El proyecto ya se encuentra en la última fase.');
        }

        // Actualizar datos generales
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'end_date' => 'nullable|date',
        ]);
        $project->update($validated);
        return back()->with('success', 'Proyecto actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);
        if ($project->user_id !== auth()->id() && auth()->user()->role !== 'coordinador') {
            return back()->with('error', 'No tienes permisos para eliminar este proyecto.');
        }
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Proyecto eliminado exitosamente.');
    }
}
