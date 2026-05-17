@extends('layouts.app')

@section('title', 'Dashboard - AGYS')
@section('header', 'Dashboard de Proyectos')

@section('content')

@if(session('success'))
    <div class="alert alert-success">✓ {{ session('success') }}</div>
@endif

<!-- Metrics -->
<div class="metrics-grid">
    <div class="metric-card">
        <div class="metric-icon primary">
            <svg viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
        </div>
        <div class="metric-info">
            <p>Total Proyectos</p>
            <h4>{{ $projects->count() }}</h4>
        </div>
    </div>
    <div class="metric-card">
        <div class="metric-icon success">
            <svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        </div>
        <div class="metric-info">
            <p>En Desarrollo</p>
            <h4>{{ $projects->where('status', 'En progreso')->count() }}</h4>
        </div>
    </div>
    <div class="metric-card">
        <div class="metric-icon warning">
            <svg viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
        </div>
        <div class="metric-info">
            <p>Docs. Pendientes</p>
            <h4>{{ \App\Models\Document::where('status', 'Pendiente')->count() }}</h4>
        </div>
    </div>
    <div class="metric-card">
        <div class="metric-icon info">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
        </div>
        <div class="metric-info">
            <p>En Cierre</p>
            <h4>{{ $projects->where('status', 'Cierre')->count() }}</h4>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 20px; margin-bottom: 28px;">
    <div class="card" style="margin-bottom: 0;">
        <div class="card-header"><h4 class="card-title">Distribución por Fase</h4></div>
        <div class="card-body" style="display: flex; justify-content: center; align-items: center; height: 220px;">
            <canvas id="chartPhase"></canvas>
        </div>
    </div>
    <div class="card" style="margin-bottom: 0;">
        <div class="card-header"><h4 class="card-title">Estado del Portafolio</h4></div>
        <div class="card-body" style="display: flex; justify-content: center; align-items: center; height: 220px;">
            <canvas id="chartStatus"></canvas>
        </div>
    </div>
    <div class="card" style="margin-bottom: 0;">
        <div class="card-header"><h4 class="card-title">Documentos</h4></div>
        <div class="card-body" style="display: flex; justify-content: center; align-items: center; height: 220px;">
            <canvas id="chartDocs"></canvas>
        </div>
    </div>
    <div class="card" style="margin-bottom: 0;">
        <div class="card-header"><h4 class="card-title">Carga de Trabajo</h4></div>
        <div class="card-body" style="display: flex; justify-content: center; align-items: center; height: 220px;">
            <canvas id="chartTasks"></canvas>
        </div>
    </div>
</div>

<!-- Projects Table -->
<div class="card">
    <div class="card-header">
        <h4 class="card-title">Portafolio de Proyectos</h4>
        <a href="{{ route('projects.create') }}" class="btn btn-primary btn-sm">
            <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            Nuevo Proyecto
        </a>
    </div>
    <div style="padding: 12px 20px; border-bottom: 1px solid var(--border);">
        <form method="GET" action="{{ route('projects.index') }}" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
            <div style="flex: 2;"><input type="text" name="search" class="form-control" placeholder="🔍 Buscar proyecto..." value="{{ request('search') }}" style="padding: 8px 12px;"></div>
            <div style="flex: 1;"><select name="type" class="form-control" style="padding: 8px 12px;"><option value="">Todos los tipos</option><option {{ request('type')=='Interno' ? 'selected' : '' }}>Interno</option><option {{ request('type')=='Externo' ? 'selected' : '' }}>Externo</option></select></div>
            <div style="flex: 1;"><select name="status" class="form-control" style="padding: 8px 12px;"><option value="">Todos los estados</option><option {{ request('status')=='En progreso' ? 'selected' : '' }}>En progreso</option><option {{ request('status')=='Cierre' ? 'selected' : '' }}>Cierre</option><option {{ request('status')=='Cerrado' ? 'selected' : '' }}>Cerrado</option></select></div>
            <div style="flex: 1;"><select name="user_id" class="form-control" style="padding: 8px 12px;"><option value="">Todos los PM</option>@foreach($users as $u)<option value="{{ $u->id }}" {{ request('user_id')==$u->id ? 'selected' : '' }}>{{ $u->name }}</option>@endforeach</select></div>
            <button type="submit" class="btn btn-primary btn-sm">Filtrar</button>
            <a href="{{ route('projects.index') }}" class="btn btn-ghost btn-sm">Limpiar</a>
        </form>
    </div>
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 28%;">Proyecto</th>
                        <th style="width: 10%;">Tipo</th>
                        <th style="width: 12%;">Responsable</th>
                        <th style="width: 38%;">Progreso Metodológico</th>
                        <th style="width: 12%; text-align: center;">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                    <tr>
                        <td>
                            <div style="font-weight: 700; color: var(--dark); margin-bottom: 2px;">{{ $project->name }}</div>
                            <div style="font-size: 0.7rem; color: var(--text-muted);">
                                Inicio: {{ \Carbon\Carbon::parse($project->start_date)->format('d M, Y') }}
                            </div>
                        </td>
                        <td>
                            @if($project->type == 'Interno')
                                <span class="badge badge-soft-primary">Interno</span>
                            @else
                                <span class="badge badge-soft-warning">Externo</span>
                            @endif
                        </td>
                        <td style="font-weight: 500;">{{ $project->user->name ?? 'N/A' }}</td>
                        <td>
                            <div class="project-tracker" style="margin: 0; padding: 0;">
                                @php $pNames = ['Inicio', 'Planificación', 'Ejecución', 'Despliegue', 'Cierre']; @endphp
                                @foreach($pNames as $idx => $pName)
                                    @php
                                        $n = $idx + 1;
                                        if ($project->status === 'Cerrado') {
                                            $cls = 'completed';
                                        } else {
                                            $cls = $n == $project->phase_id ? 'active' : ($n < $project->phase_id ? 'completed' : '');
                                        }
                                    @endphp
                                    <div class="tracker-step {{ $cls }}">
                                        <div class="tracker-icon" style="width: 28px; height: 28px; font-size: 0.65rem;">
                                            @if($project->status === 'Cerrado' || $n < $project->phase_id) ✓ @else {{ $n }} @endif
                                        </div>
                                        <span class="tracker-label" style="font-size: 0.6rem;">{{ $pName }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </td>
                        <td style="text-align: center;">
                            <a href="{{ route('projects.show', $project->id) }}" class="btn btn-soft-primary btn-sm">Gestionar</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg>
                                <h5>Sin proyectos registrados</h5>
                                <p>Registra el primer proyecto para iniciar el seguimiento metodológico.</p>
                                <a href="{{ route('projects.create') }}" class="btn btn-primary">Crear Proyecto</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fontFamily = "'Inter', sans-serif";
    Chart.defaults.font.family = fontFamily;
    Chart.defaults.font.size = 11;
    Chart.defaults.plugins.legend.labels.usePointStyle = true;
    Chart.defaults.plugins.legend.labels.pointStyle = 'circle';
    Chart.defaults.plugins.legend.labels.padding = 12;

    // 1. Distribution by Phase - Doughnut
    new Chart(document.getElementById('chartPhase'), {
        type: 'doughnut',
        data: {
            labels: ['Inicio', 'Planificación', 'Ejecución', 'Despliegue', 'Cierre'],
            datasets: [{
                data: @json($charts['byPhase']),
                backgroundColor: ['#6366f1', '#8b5cf6', '#06b6d4', '#f59e0b', '#10b981'],
                borderWidth: 0,
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            cutout: '65%',
            plugins: { legend: { position: 'bottom', labels: { font: { size: 10 } } } }
        }
    });

    // 2. Portfolio Status - Doughnut
    new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: {
            labels: ['En progreso', 'En cierre', 'Cerrado'],
            datasets: [{
                data: @json($charts['byStatus']),
                backgroundColor: ['#6366f1', '#f59e0b', '#10b981'],
                borderWidth: 0,
                hoverOffset: 6
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            cutout: '65%',
            plugins: { legend: { position: 'bottom', labels: { font: { size: 10 } } } }
        }
    });

    // 3. Documents Status - Bar
    new Chart(document.getElementById('chartDocs'), {
        type: 'bar',
        data: {
            labels: ['Aprobados', 'Pendientes', 'Rechazados'],
            datasets: [{
                data: @json($charts['docsByStatus']),
                backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
                borderRadius: 6,
                barThickness: 28
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f1f5f9' } },
                x: { grid: { display: false } }
            }
        }
    });

    // 4. Tasks Workload - Horizontal Bar
    new Chart(document.getElementById('chartTasks'), {
        type: 'bar',
        data: {
            labels: ['Por hacer', 'En progreso', 'Revisión', 'Completado'],
            datasets: [{
                data: @json($charts['tasksByStatus']),
                backgroundColor: ['#94a3b8', '#6366f1', '#f59e0b', '#10b981'],
                borderRadius: 6,
                barThickness: 18
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f1f5f9' } },
                y: { grid: { display: false } }
            }
        }
    });
});
</script>
@endsection
