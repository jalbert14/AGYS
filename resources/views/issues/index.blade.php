@extends('layouts.app')
@section('title', 'Incidencias - ' . $project->name)
@section('header', 'Incidencias del Proyecto')
@section('content')
@if(session('success'))<div class="alert alert-success">✓ {{ session('success') }}</div>@endif

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div><h3 style="font-weight: 800; color: var(--dark);">{{ $project->name }}</h3></div>
    <a href="{{ route('projects.show', $project->id) }}" class="btn btn-ghost">← Volver al proyecto</a>
</div>

<div style="display: flex; gap: 24px;">
    <div style="flex: 2;">
        <div class="card">
            <div class="card-header"><h4 class="card-title">Registro de Incidencias</h4><span class="badge badge-soft-primary">{{ $project->issues->count() }}</span></div>
            <div class="card-body" style="padding: 0;">
                <table class="table">
                    <thead><tr><th>Título</th><th>Tipo</th><th>Prioridad</th><th>Severidad</th><th>Estado</th><th>Reportado</th><th>Acciones</th></tr></thead>
                    <tbody>
                        @forelse($project->issues as $issue)
                        <tr>
                            <td style="font-weight: 600;">{{ $issue->title }}</td>
                            <td><span class="badge badge-soft-{{ $issue->type == 'Bug' ? 'danger' : ($issue->type == 'Mejora' ? 'success' : 'info') }}">{{ $issue->type }}</span></td>
                            <td><span class="badge badge-soft-{{ $issue->priority == 'Crítica' ? 'danger' : ($issue->priority == 'Alta' ? 'warning' : 'primary') }}">{{ $issue->priority }}</span></td>
                            <td>{{ $issue->severity }}</td>
                            <td>
                                <form action="{{ route('issues.updateStatus', $issue->id) }}" method="POST" style="display:inline;">@csrf @method('PUT')
                                    <select name="status" class="form-control" style="padding: 4px 8px; font-size: 0.75rem; width: auto;" onchange="this.form.submit()">
                                        @foreach(['Abierto', 'En progreso', 'Resuelto', 'Cerrado'] as $s)<option {{ $issue->status == $s ? 'selected' : '' }}>{{ $s }}</option>@endforeach
                                    </select>
                                </form>
                            </td>
                            <td><small>{{ $issue->reporter->name ?? 'N/A' }}</small></td>
                            <td><form action="{{ route('issues.destroy', $issue->id) }}" method="POST" onsubmit="return confirm('¿Eliminar?');">@csrf @method('DELETE')<button class="btn btn-soft-danger btn-sm">×</button></form></td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="empty-state" style="padding: 30px;">No hay incidencias registradas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div style="flex: 1;">
        <div class="card">
            <div class="card-header"><h4 class="card-title">Reportar Incidencia</h4></div>
            <div class="card-body">
                <form action="{{ route('issues.store', $project->id) }}" method="POST">
                    @csrf
                    <div class="form-group"><label class="form-label">Título</label><input type="text" name="title" class="form-control" required></div>
                    <div class="form-group"><label class="form-label">Descripción</label><textarea name="description" class="form-control" rows="2"></textarea></div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div class="form-group"><label class="form-label">Tipo</label><select name="type" class="form-control"><option>Bug</option><option>Mejora</option><option>Solicitud</option><option>Pregunta</option></select></div>
                        <div class="form-group"><label class="form-label">Prioridad</label><select name="priority" class="form-control"><option>Baja</option><option selected>Media</option><option>Alta</option><option>Crítica</option></select></div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div class="form-group"><label class="form-label">Severidad</label><select name="severity" class="form-control"><option>Menor</option><option selected>Normal</option><option>Mayor</option><option>Bloqueante</option></select></div>
                        <div class="form-group"><label class="form-label">Asignar</label><select name="assigned_to" class="form-control"><option value="">Sin asignar</option>@foreach($users as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach</select></div>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Reportar</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
