@extends('layouts.app')
@section('title', 'Kanban - ' . $project->name)
@section('header', 'Tablero Kanban')
@section('content')
@if(session('success'))<div class="alert alert-success">✓ {{ session('success') }}</div>@endif

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div><h3 style="font-weight: 800; color: var(--dark);">{{ $project->name }}</h3><small class="text-muted">Tareas y actividades del proyecto</small></div>
    <a href="{{ route('projects.show', $project->id) }}" class="btn btn-ghost">← Volver al proyecto</a>
</div>

<!-- New Task Form -->
<div class="card" style="margin-bottom: 24px;">
    <div class="card-header"><h4 class="card-title">Nueva Tarea</h4></div>
    <div class="card-body">
        <form action="{{ route('tasks.store', $project->id) }}" method="POST" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;">
            @csrf
            <div class="form-group mb-0" style="flex: 2;"><label class="form-label">Título</label><input type="text" name="title" class="form-control" required></div>
            <div class="form-group mb-0" style="flex: 1;"><label class="form-label">Prioridad</label><select name="priority" class="form-control"><option>Baja</option><option selected>Media</option><option>Alta</option><option>Urgente</option></select></div>
            <div class="form-group mb-0" style="flex: 1;"><label class="form-label">Asignar a</label><select name="assigned_to" class="form-control"><option value="">Sin asignar</option>@foreach($users as $u)<option value="{{ $u->id }}">{{ $u->name }}</option>@endforeach</select></div>
            <div class="form-group mb-0" style="flex: 0.8;"><label class="form-label">Fecha límite</label><input type="date" name="due_date" class="form-control"></div>
            <button type="submit" class="btn btn-primary">+ Crear</button>
        </form>
    </div>
</div>

<!-- Kanban Board -->
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px;">
    @foreach(['Por hacer', 'En progreso', 'Revisión', 'Completado'] as $col)
    @php
        $colors = ['Por hacer' => 'var(--text-muted)', 'En progreso' => 'var(--primary)', 'Revisión' => 'var(--warning)', 'Completado' => 'var(--success)'];
        $colTasks = $project->tasks->where('status', $col);
    @endphp
    <div>
        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 2px solid {{ $colors[$col] }};">
            <span style="font-weight: 700; font-size: 0.8125rem; color: var(--dark);">{{ $col }}</span>
            <span class="badge" style="background: {{ $colors[$col] }}15; color: {{ $colors[$col] }};">{{ $colTasks->count() }}</span>
        </div>
        @forelse($colTasks as $task)
        <div class="card" style="margin-bottom: 10px;">
            <div class="card-body" style="padding: 14px;">
                <div style="font-weight: 700; font-size: 0.8125rem; margin-bottom: 6px;">{{ $task->title }}</div>
                <div style="display: flex; gap: 4px; flex-wrap: wrap; margin-bottom: 8px;">
                    <span class="badge badge-soft-{{ $task->priority == 'Urgente' ? 'danger' : ($task->priority == 'Alta' ? 'warning' : ($task->priority == 'Media' ? 'primary' : 'info')) }}">{{ $task->priority }}</span>
                    @if($task->assignee)<span class="badge badge-soft-info">{{ $task->assignee->name }}</span>@endif
                    @if($task->due_date)<span class="badge" style="background: var(--bg); color: var(--text-muted);">{{ \Carbon\Carbon::parse($task->due_date)->format('d/m') }}</span>@endif
                </div>
                <div style="display: flex; gap: 4px;">
                    @foreach(['Por hacer', 'En progreso', 'Revisión', 'Completado'] as $st)
                        @if($st !== $task->status)
                        <form action="{{ route('tasks.updateStatus', $task->id) }}" method="POST" style="display:inline;">@csrf @method('PUT')<input type="hidden" name="status" value="{{ $st }}"><button class="btn btn-sm btn-ghost" style="padding: 2px 6px; font-size: 0.6rem;">{{ $st == 'Completado' ? '✓' : ($st == 'En progreso' ? '▶' : ($st == 'Revisión' ? '👁' : '↩')) }}</button></form>
                        @endif
                    @endforeach
                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Eliminar?');">@csrf @method('DELETE')<button class="btn btn-sm btn-soft-danger" style="padding: 2px 6px; font-size: 0.6rem;">×</button></form>
                </div>
            </div>
        </div>
        @empty
        <div style="text-align: center; padding: 24px; color: var(--text-muted); font-size: 0.75rem; border: 1px dashed var(--border); border-radius: var(--radius-sm);">Sin tareas</div>
        @endforelse
    </div>
    @endforeach
</div>
@endsection
