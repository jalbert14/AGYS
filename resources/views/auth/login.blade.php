<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - AGYS</title>
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body>
    <div class="login-page">
        <div class="login-left">
            <div class="login-card">
                <div style="text-align: center; margin-bottom: 36px;">
                    <div class="logo-icon" style="width: 56px; height: 56px; font-size: 20px; margin: 0 auto 16px;">AG</div>
                    <h2 style="color: #fff; font-size: 1.5rem; font-weight: 800; letter-spacing: -0.5px;">AGYS</h2>
                    <p style="color: #64748b; font-size: 0.85rem; margin-top: 4px;">Sistema de Gestión de Proyectos TI</p>
                    <p style="color: #475569; font-size: 0.75rem;">Cancillería MPPRE</p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger" style="border-color: rgba(239,68,68,0.3); background: rgba(239,68,68,0.1); color: #fca5a5;">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" name="email" required autofocus value="{{ old('email') }}" placeholder="usuario@mppre.gob.ve">
                    </div>
                    <div class="form-group" style="margin-bottom: 28px;">
                        <label class="form-label">Contraseña</label>
                        <input type="password" class="form-control" name="password" required placeholder="••••••••">
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">
                        Iniciar Sesión
                    </button>
                </form>

                <div style="margin-top: 32px; padding-top: 24px; border-top: 1px solid rgba(255,255,255,0.06); text-align: center;">
                    <p style="color: #475569; font-size: 0.7rem; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px; font-weight: 600;">Accesos Demo</p>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 6px; font-size: 0.75rem;">
                        <div style="background: rgba(255,255,255,0.03); padding: 8px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.06);">
                            <div style="color: #94a3b8; font-weight: 600;">Coordinador</div>
                            <div style="color: #64748b;">diana@mppre.gob.ve</div>
                        </div>
                        <div style="background: rgba(255,255,255,0.03); padding: 8px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.06);">
                            <div style="color: #94a3b8; font-weight: 600;">Analista</div>
                            <div style="color: #64748b;">angelymar@mppre.gob.ve</div>
                        </div>
                    </div>
                    <p style="color: #475569; font-size: 0.7rem; margin-top: 8px;">Contraseña: <strong style="color: #94a3b8;">password</strong></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
