@extends('layouts.app')
@section('title', 'Tablas Maestras - AGYS')
@section('header', 'Tablas Maestras')
@section('content')
@if(session('success'))<div class="alert alert-success">✓ {{ session('success') }}</div>@endif

<div class="card">
    <div class="card-header"><h4 class="card-title">Catálogo de Fases Metodológicas</h4></div>
    <div class="card-body" style="padding: 0;">
        <table class="table">
            <thead><tr><th style="width: 5%;">ID</th><th style="width: 30%;">Nombre</th><th style="width: 50%;">Descripción</th><th style="width: 15%;">Acción</th></tr></thead>
            <tbody>
                @foreach($phases as $phase)
                <tr>
                    <form action="{{ route('master.phases.update', $phase->id) }}" method="POST">@csrf @method('PUT')
                    <td style="font-weight: 700; color: var(--primary);">{{ $phase->id }}</td>
                    <td><input type="text" name="name" value="{{ $phase->name }}" class="form-control" required></td>
                    <td><input type="text" name="description" value="{{ $phase->description }}" class="form-control" required></td>
                    <td><button type="submit" class="btn btn-soft-primary btn-sm">Guardar</button></td>
                    </form>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
