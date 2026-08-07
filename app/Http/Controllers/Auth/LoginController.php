<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Mostrar el formulario de inicio de sesión.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Manejar el intento de inicio de sesión.
     *
     * @throws ValidationException
     */
    public function login(Request $request): RedirectResponse
    {
        // Validar las credenciales
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Intentar autenticar al usuario
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            // Si falla, lanzar excepción de validación con mensaje amigable
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        // Regenerar la sesión para prevenir fijación de sesión
        $request->session()->regenerate();

        // Redirigir al dashboard
        return redirect()->intended(route('dashboard'));
    }

    /**
     * Cerrar la sesión del usuario.
     */
    public function logout(Request $request): RedirectResponse
    {
        // Cerrar sesión
        Auth::logout();

        // Invalidar la sesión actual
        $request->session()->invalidate();

        // Regenerar token CSRF
        $request->session()->regenerateToken();

        // Redirigir al login con mensaje de éxito
        return redirect()->route('login')
            ->with('success', __('Has cerrado sesión correctamente.'));
    }
}
