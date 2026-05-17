@extends('layouts.app')
@section('title', 'Usuarios - AGYS')
@section('header', 'Gestión de Usuarios')
@section('content')
@if(session('success'))<div class="alert alert-success">✓ {{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger">✕ {{ session('error') }}</div>@endif

<div style="display: flex; gap: 24px;">
    <div style="flex: 2;">
        <div class="card">
            <div class="card-header"><h4 class="card-title">Listado de Usuarios</h4><span class="badge badge-soft-primary">{{ $users->count() }}</span></div>
            <div class="card-body" style="padding: 0;">
                <table class="table">
                    <thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Acciones</th></tr></thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td style="font-weight: 600;">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td><span class="badge badge-soft-{{ $user->role=='coordinador' ? 'primary' : 'info' }}">{{ ucfirst($user->role) }}</span></td>
                            <td>
                                @if(auth()->id() !== $user->id)
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Eliminar usuario?');">@csrf @method('DELETE')<button class="btn btn-soft-danger btn-sm">Eliminar</button></form>
                                @else <span class="badge badge-soft-success">Tú</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div style="flex: 1;">
        <div class="card">
            <div class="card-header"><h4 class="card-title">Registrar Usuario</h4></div>
            <div class="card-body">
                <form action="{{ route('users.store') }}" method="POST">
                    @csrf
                    <div class="form-group"><label class="form-label">Nombre</label><input type="text" name="name" class="form-control" required></div>
                    <div class="form-group"><label class="form-label">Correo</label><input type="email" name="email" class="form-control" required></div>
                    <div class="form-group"><label class="form-label">Rol</label><select name="role" class="form-control"><option value="analista">Analista</option><option value="coordinador">Coordinador</option></select></div>
                    <div class="form-group"><label class="form-label">Contraseña</label><input type="text" name="password" class="form-control" value="password" required></div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Crear Usuario</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
