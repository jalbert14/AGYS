@extends('layouts.app')
@section('title', 'Mi Perfil - AGYS')
@section('header', 'Mi Perfil')
@section('content')
<div style="max-width: 560px;">
    <div class="card">
        <div class="card-header"><h4 class="card-title">Información de la Cuenta</h4></div>
        <div class="card-body">
            <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 24px; padding-bottom: 24px; border-bottom: 1px solid var(--border);">
                <div class="avatar" style="width: 56px; height: 56px; font-size: 1.25rem;">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div>
                    <div style="font-weight: 700; font-size: 1rem; color: var(--dark);">{{ auth()->user()->name }}</div>
                    <div style="color: var(--text-muted); font-size: 0.8125rem;">{{ auth()->user()->email }}</div>
                    <span class="badge badge-soft-primary" style="margin-top: 4px;">{{ ucfirst(auth()->user()->role) }}</span>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h4 class="card-title">Cambiar Contraseña</h4></div>
        <div class="card-body">
            @if(session('success'))<div class="alert alert-success">✓ {{ session('success') }}</div>@endif
            <form action="{{ route('profile.password') }}" method="POST">
                @csrf
                <div class="form-group"><label class="form-label">Contraseña Actual</label><input type="password" name="current_password" class="form-control" required>@error('current_password')<small style="color: var(--danger);">{{ $message }}</small>@enderror</div>
                <div class="form-group"><label class="form-label">Nueva Contraseña</label><input type="password" name="password" class="form-control" required>@error('password')<small style="color: var(--danger);">{{ $message }}</small>@enderror</div>
                <div class="form-group"><label class="form-label">Confirmar Contraseña</label><input type="password" name="password_confirmation" class="form-control" required></div>
                <div style="text-align: right; margin-top: 20px;"><button type="submit" class="btn btn-primary">Actualizar Contraseña</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
