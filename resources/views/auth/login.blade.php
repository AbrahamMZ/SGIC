@extends('layouts.app')

@section('title', 'Iniciar Sesión - SIGC')

@section('content')
<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <h1>SIGC</h1>
            <p>Sistema de Gestión Parroquial</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="login-form">
            @csrf

            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required 
                    autofocus
                    placeholder="tu@correo.com"
                    class="form-control"
                >
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required 
                    placeholder="••••••••"
                    class="form-control"
                >
            </div>

            <div class="form-group checkbox-group">
                <label>
                    <input type="checkbox" name="remember">
                    <span>Recordarme</span>
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                Iniciar Sesión
            </button>
        </form>

        <div class="login-footer">
            <p class="text-muted">
                ¿Problemas para ingresar? Contacta al administrador.
            </p>
        </div>
    </div>

    <div class="login-demo-info">
        <p><strong>Credenciales de prueba:</strong></p>
        <p>Admin: <code>admin@sigc.local</code> / <code>admin123</code></p>
    </div>
</div>

<style>
.login-container {
    min-height: 80vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 2rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.login-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    padding: 2.5rem;
    width: 100%;
    max-width: 420px;
}

.login-header {
    text-align: center;
    margin-bottom: 2rem;
}

.login-header h1 {
    color: #667eea;
    font-size: 2.5rem;
    margin: 0;
    font-weight: 700;
}

.login-header p {
    color: #666;
    margin: 0.5rem 0 0;
    font-size: 0.95rem;
}

.login-form {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-group label {
    font-weight: 600;
    color: #333;
    font-size: 0.9rem;
}

.form-control {
    padding: 0.75rem 1rem;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.checkbox-group label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: normal;
    cursor: pointer;
}

.checkbox-group input[type="checkbox"] {
    width: 1rem;
    height: 1rem;
    cursor: pointer;
}

.btn {
    padding: 0.875rem 1.5rem;
    border: none;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
}

.btn-block {
    width: 100%;
}

.alert-error {
    background: #fee;
    border: 1px solid #fcc;
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 1.5rem;
}

.alert-error ul {
    margin: 0;
    padding-left: 1.25rem;
    color: #c00;
}

.login-footer {
    margin-top: 1.5rem;
    text-align: center;
}

.text-muted {
    color: #888;
    font-size: 0.85rem;
    margin: 0;
}

.login-demo-info {
    margin-top: 2rem;
    background: rgba(255,255,255,0.95);
    padding: 1.5rem;
    border-radius: 8px;
    text-align: center;
}

.login-demo-info p {
    margin: 0.5rem 0;
    color: #333;
}

.login-demo-info code {
    background: #f0f0f0;
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-family: monospace;
    font-size: 0.9rem;
}
</style>
@endsection
