<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use App\Models\Project;

class DocumentController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $request->validate([
            'type' => 'required|string|max:255',
            'file' => 'required|file|max:10240',
        ]);

        $file = $request->file('file');
        $path = $file->store('documents/' . $project->id, 'public');

        $isOwner = ($project->user_id === auth()->id());
        $isCoord = (auth()->user()->role === 'coordinador');

        Document::create([
            'project_id' => $project->id,
            'phase_id' => $project->phase_id,
            'type' => $request->type,
            'status' => ($isOwner || $isCoord) ? 'Aprobado' : 'Pendiente',
            'file_path' => $path,
            'uploaded_by' => auth()->id(),
        ]);

        $msg = ($isOwner || $isCoord)
            ? 'Documento cargado y aprobado automáticamente.'
            : 'Documento cargado. Pendiente de aprobación del creador del proyecto.';

        return back()->with('success', $msg);
    }

    public function approve(Document $document)
    {
        $project = $document->project;
        if ($project->user_id !== auth()->id() && auth()->user()->role !== 'coordinador') {
            return back()->with('error', 'No tienes permisos para aprobar este documento.');
        }
        $document->update(['status' => 'Aprobado']);
        return back()->with('success', 'Documento aprobado exitosamente.');
    }

    public function reject(Document $document)
    {
        $project = $document->project;
        if ($project->user_id !== auth()->id() && auth()->user()->role !== 'coordinador') {
            return back()->with('error', 'No tienes permisos para rechazar este documento.');
        }
        $document->update(['status' => 'Rechazado']);
        return back()->with('success', 'Documento rechazado.');
    }

    public function destroy(Document $document)
    {
        $project = $document->project;
        if ($project->user_id !== auth()->id() && auth()->user()->role !== 'coordinador') {
            return back()->with('error', 'No tienes permisos para eliminar este documento.');
        }
        $document->delete();
        return back()->with('success', 'Documento eliminado.');
    }
}
