@extends('layouts.app')

@section('title', 'Nuevo Proyecto - AGYS')
@section('header', 'Registrar Proyecto')

@section('content')
<div style="display: flex; gap: 24px; align-items: flex-start;">
    <div style="flex: 1;">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Fase 1 — Acta de Constitución</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('projects.store') }}" method="POST">
                    @csrf
                    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 16px;">
                        <div class="form-group mb-0">
                            <label class="form-label">Nombre del Proyecto *</label>
                            <input type="text" name="name" class="form-control" placeholder="Ej. Sistema de Autenticación" required>
                        </div>
                        <div class="form-group mb-0">
                            <label class="form-label">Clasificación *</label>
                            <select name="type" class="form-control" required>
                                <option value="Interno">Interno</option>
                                <option value="Externo">Externo</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group" style="margin-top: 16px;">
                        <label class="form-label">Propósito / Descripción *</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Justificación del proyecto..." required></textarea>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="form-group">
                            <label class="form-label">Fecha de Inicio *</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Fecha de Cierre Estimada</label>
                            <input type="date" name="end_date" class="form-control">
                        </div>
                    </div>
                    <hr class="divider">
                    <h5 style="font-size: 0.8125rem; font-weight: 700; margin-bottom: 16px;">Parámetros de Gestión</h5>
                    <div class="form-group">
                        <label class="form-label">Objetivos y Requerimientos</label>
                        <textarea name="objectives" class="form-control" rows="2" placeholder="Objetivos estratégicos..."></textarea>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="form-group">
                            <label class="form-label">Sponsor</label>
                            <input type="text" class="form-control" placeholder="Nombre y cargo">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Presupuesto</label>
                            <input type="text" class="form-control" placeholder="Ej. Recursos internos">
                        </div>
                    </div>
                    <div style="margin-top: 24px; display: flex; justify-content: flex-end; gap: 12px; padding-top: 20px; border-top: 1px solid var(--border);">
                        <a href="{{ route('projects.index') }}" class="btn btn-ghost">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Generar Acta e Iniciar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div style="flex: 0 0 340px;">
        <div class="card">
            <div class="card-header"><h4 class="card-title" style="color: var(--primary);">Guía Metodológica</h4></div>
            <div class="card-body">
                <div class="info-box primary" style="margin-bottom: 16px;">El proyecto se registrará en <strong>Fase 1: Inicio</strong>.</div>
                <div class="info-box warning"><strong>Clasificación:</strong> Si es <em>Interno</em>, se activará Control de Cambios en Fase 3. Si es <em>Externo</em>, se habilitarán Modelos de Certificación.</div>
            </div>
        </div>
    </div>
</div>
@endsection
