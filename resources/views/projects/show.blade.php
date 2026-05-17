@extends('layouts.app')
@section('title', $project->name . ' - AGYS')
@section('header', 'Gestión del Proyecto')
@section('content')

@if(session('success'))<div class="alert alert-success">✓ {{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger">✕ {{ session('error') }}</div>@endif

<!-- Project Header -->
<div class="card" style="margin-bottom: 24px;">
    <div class="card-body" style="padding: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 20px; flex-wrap: wrap;">
            <div>
                <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--dark); letter-spacing: -0.3px; margin-bottom: 8px;">{{ $project->name }}</h3>
                <p style="color: var(--text-muted); font-size: 0.8125rem; margin-bottom: 10px;">
                    Creado por <strong style="color: var(--text);">{{ $project->user->name }}</strong> · {{ \Carbon\Carbon::parse($project->start_date)->format('d/m/Y') }}
                    @if($project->end_date) · Cierre est.: {{ \Carbon\Carbon::parse($project->end_date)->format('d/m/Y') }} @endif
                </p>
                <div style="display: flex; gap: 6px;">
                    <span class="badge badge-soft-{{ $project->type == 'Interno' ? 'primary' : 'warning' }}">{{ $project->type }}</span>
                    <span class="badge badge-soft-success">{{ $project->status }}</span>
                </div>
            </div>
            <div style="display: flex; gap: 10px;">
                @if($project->status !== 'Cerrado')
                    @if(($project->user_id === auth()->id() || auth()->user()->role === 'coordinador'))
                        @if($project->phase_id < 5)
                        <form action="{{ route('projects.update', $project->id) }}" method="POST">
                            @csrf @method('PUT')
                            <input type="hidden" name="advance_phase" value="1">
                            <button type="submit" class="btn btn-primary" onclick="return confirm('¿Avanzar a la siguiente fase?')">Avanzar Fase →</button>
                        </form>
                        @elseif($project->phase_id == 5)
                        <form action="{{ route('projects.update', $project->id) }}" method="POST">
                            @csrf @method('PUT')
                            <input type="hidden" name="close_project" value="1">
                            <button type="submit" class="btn btn-soft-success" onclick="return confirm('¿Cerrar definitivamente el proyecto? Esta acción registrará la fecha de cierre real.')">
                                ✓ Cerrar Proyecto
                            </button>
                        </form>
                        @endif
                    @endif
                @else
                    <span class="badge badge-soft-success" style="padding: 8px 16px; font-size: 0.8125rem;">✓ Proyecto Cerrado</span>
                @endif
                <a href="{{ route('projects.index') }}" class="btn btn-ghost">← Volver</a>
            </div>
        </div>
        <div class="project-tracker" style="margin-top: 28px;">
            @php $pNames = ['Inicio', 'Planificación', 'Ejecución', 'Despliegue', 'Cierre']; @endphp
            @foreach($pNames as $idx => $pName)
                @php $n = $idx + 1; $cls = $n == $project->phase_id ? 'active' : ($n < $project->phase_id ? 'completed' : ''); @endphp
                <div class="tracker-step {{ $cls }}">
                    <div class="tracker-icon">@if($n < $project->phase_id) ✓ @else {{ $n }} @endif</div>
                    <span class="tracker-label">{{ $pName }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Module Navigation -->
<div style="display: flex; gap: 10px; margin-bottom: 24px; flex-wrap: wrap;">
    <a href="{{ route('tasks.index', $project->id) }}" class="btn btn-soft-primary">📋 Tablero Kanban <span class="badge badge-soft-primary" style="margin-left: 4px;">{{ $project->tasks->count() }}</span></a>
    <a href="{{ route('issues.index', $project->id) }}" class="btn btn-soft-danger">🐛 Incidencias <span class="badge badge-soft-danger" style="margin-left: 4px;">{{ $project->issues->where('status', '!=', 'Cerrado')->count() }}</span></a>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
    <!-- Left: Documents -->
    <div>
        <div class="card">
            <div class="card-header"><h4 class="card-title">Cargar Documento</h4></div>
            <div class="card-body">
                <form action="{{ route('documents.store', $project->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Tipo de Documento</label>
                        <select name="type" class="form-control" required>
                            @if($project->phase_id == 1)
                                <option>Acta de Constitución</option><option>Minuta de Reunión</option><option>Listado de Asistencias</option>
                            @elseif($project->phase_id == 2)
                                <option>Plan de Gestión de Riesgos</option><option>Matriz Probabilidad-Impacto</option><option>Registro de Riesgos</option>
                            @elseif($project->phase_id == 3)
                                <option>Informe de Requerimientos</option><option>Documento Técnico</option>
                                @if($project->type=='Interno')<option>Control de Cambios</option>@else<option>Modelo de Certificación</option><option>Plantilla Incidencias</option>@endif
                            @elseif($project->phase_id == 4)
                                <option>Ficha Técnica</option><option>Control de Cambios (Despliegue)</option>
                            @elseif($project->phase_id == 5)
                                <option>Acta de Aceptación</option><option>Acta de Cierre</option><option>Lecciones Aprendidas</option>
                            @endif
                            <option>Otro</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Archivo (máx 10MB)</label>
                        <input type="file" name="file" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Subir Documento</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Documentos</h4>
                <span class="badge badge-soft-primary">{{ $project->documents->count() }}</span>
            </div>
            <div class="card-body" style="padding: 0;">
                <table class="table">
                    <thead><tr><th>Tipo</th><th>Fase</th><th>Subido por</th><th>Estado</th><th>Acciones</th></tr></thead>
                    <tbody>
                        @forelse($project->documents as $doc)
                        <tr>
                            <td><strong>{{ $doc->type }}</strong><br><small class="text-muted">{{ $doc->created_at->format('d/m/Y H:i') }}</small></td>
                            <td><span class="badge badge-soft-info">F{{ $doc->phase_id }}</span></td>
                            <td>{{ $doc->uploader->name ?? 'N/A' }}</td>
                            <td>
                                @if($doc->status=='Aprobado')<span class="badge badge-soft-success">Aprobado</span>
                                @elseif($doc->status=='Pendiente')<span class="badge badge-soft-warning">Pendiente</span>
                                @else<span class="badge badge-soft-danger">Rechazado</span>@endif
                            </td>
                            <td>
                                <div style="display: flex; gap: 4px; flex-wrap: wrap;">
                                    <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="btn btn-soft-primary btn-sm">Ver</a>
                                    @if($doc->status=='Pendiente' && ($project->user_id===auth()->id() || auth()->user()->role==='coordinador'))
                                        <form action="{{ route('documents.approve', $doc->id) }}" method="POST" style="display:inline;">@csrf<button class="btn btn-soft-success btn-sm">✓</button></form>
                                        <form action="{{ route('documents.reject', $doc->id) }}" method="POST" style="display:inline;">@csrf<button class="btn btn-soft-danger btn-sm">✕</button></form>
                                    @endif
                                    @if($project->user_id===auth()->id() || auth()->user()->role==='coordinador')
                                        <form action="{{ route('documents.destroy', $doc->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Eliminar?');">@csrf @method('DELETE')<button class="btn btn-soft-danger btn-sm">🗑</button></form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="empty-state" style="padding: 30px;">No hay documentos cargados aún.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right: Meetings -->
    <div>
        <div class="card">
            <div class="card-header"><h4 class="card-title">Registrar Minuta</h4></div>
            <div class="card-body">
                <form action="{{ route('meetings.store', $project->id) }}" method="POST">
                    @csrf
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div class="form-group"><label class="form-label">Objetivo</label><input type="text" name="objective" class="form-control" required></div>
                        <div class="form-group"><label class="form-label">Fecha</label><input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required></div>
                    </div>
                    <div class="form-group"><label class="form-label">Acuerdos</label><textarea name="agreements" class="form-control" rows="2"></textarea></div>
                    <div class="form-group"><label class="form-label">Observaciones</label><textarea name="observations" class="form-control" rows="2"></textarea></div>
                    <div class="form-group"><label class="form-label">Asistentes <small class="text-muted">(separados por coma)</small></label><input type="text" name="participants" class="form-control" placeholder="Diana Luciotti, Hector Pernia"></div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Guardar Minuta</button>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h4 class="card-title">Historial de Minutas</h4><span class="badge badge-soft-primary">{{ $project->meetings->count() }}</span></div>
            <div class="card-body" style="padding: 0;">
                @forelse($project->meetings->sortByDesc('date') as $meeting)
                <div class="meeting-item">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <div>
                            <div style="font-weight: 700; font-size: 0.8125rem; color: var(--dark); margin-bottom: 2px;">{{ $meeting->objective }}</div>
                            <small class="text-muted">{{ \Carbon\Carbon::parse($meeting->date)->format('d/m/Y') }}</small>
                        </div>
                        @if($project->user_id===auth()->id() || auth()->user()->role==='coordinador')
                        <form action="{{ route('meetings.destroy', $meeting->id) }}" method="POST" onsubmit="return confirm('¿Eliminar?');">@csrf @method('DELETE')<button class="btn btn-soft-danger btn-sm">×</button></form>
                        @endif
                    </div>
                    @if($meeting->agreements)<p style="margin-top: 8px; font-size: 0.8125rem;"><strong>Acuerdos:</strong> {{ $meeting->agreements }}</p>@endif
                    @if($meeting->observations)<p style="margin-top: 4px; font-size: 0.75rem; color: var(--text-muted);">{{ $meeting->observations }}</p>@endif
                    @if($meeting->attendances->count())<div style="margin-top: 8px; display: flex; gap: 4px; flex-wrap: wrap;">@foreach($meeting->attendances as $a)<span class="badge badge-soft-info">{{ $a->participant_name }}</span>@endforeach</div>@endif
                </div>
                @empty
                <div class="empty-state" style="padding: 30px;">No hay minutas registradas.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Bottom Row: Activity Log + Notes -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-top: 24px;">
    <!-- Activity Log -->
    <div class="card">
        <div class="card-header"><h4 class="card-title">📜 Log de Actividad</h4></div>
        <div class="card-body" style="padding: 0; max-height: 400px; overflow-y: auto;">
            @forelse($project->activityLogs->sortByDesc('created_at')->take(20) as $log)
            <div style="padding: 12px 20px; border-bottom: 1px solid var(--border); display: flex; gap: 12px; align-items: flex-start;">
                <span style="font-size: 1.1rem;">{{ $log->icon }}</span>
                <div style="flex: 1;">
                    <div style="font-size: 0.8125rem;"><strong>{{ $log->user->name ?? 'Sistema' }}</strong> {{ $log->description }}</div>
                    <small class="text-muted">{{ $log->created_at->diffForHumans() }}</small>
                </div>
            </div>
            @empty
            <div class="empty-state" style="padding: 30px;">No hay actividad registrada aún.</div>
            @endforelse
        </div>
    </div>

    <!-- Notes / Wiki -->
    <div>
        <div class="card">
            <div class="card-header"><h4 class="card-title">📝 Notas del Proyecto</h4></div>
            <div class="card-body">
                <form action="{{ route('notes.store', $project->id) }}" method="POST">
                    @csrf
                    <div class="form-group"><label class="form-label">Título</label><input type="text" name="title" class="form-control" required></div>
                    <div class="form-group"><label class="form-label">Contenido</label><textarea name="content" class="form-control" rows="3" required></textarea></div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Guardar Nota</button>
                </form>
            </div>
        </div>
        @foreach($project->notes->sortByDesc('created_at') as $note)
        <div class="card">
            <div class="card-body" style="padding: 16px 20px;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <div style="font-weight: 700; font-size: 0.875rem; margin-bottom: 4px;">{{ $note->title }}</div>
                        <small class="text-muted">{{ $note->user->name }} · {{ $note->created_at->diffForHumans() }}</small>
                    </div>
                    <form action="{{ route('notes.destroy', $note->id) }}" method="POST" onsubmit="return confirm('¿Eliminar?');">@csrf @method('DELETE')<button class="btn btn-soft-danger btn-sm">×</button></form>
                </div>
                <p style="margin-top: 10px; font-size: 0.8125rem; line-height: 1.6; white-space: pre-wrap;">{{ $note->content }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
