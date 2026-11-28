<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UsuarioRegistroController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'telefono' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt(['telefono' => $data['telefono'], 'password' => $data['password']])) {
            $request->session()->regenerate();
            return redirect()->intended(route('ventas.index'));
        }

        return back()->withErrors(['telefono' => 'Teléfono o contraseña incorrectos.'])->onlyInput('telefono');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nombre'   => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'telefono' => 'required|digits_between:7,15|unique:usuarios,telefono',
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        
        $usuario = Usuario::create([
            'nombre'     => $data['nombre'],
            'apellido'   => $data['apellido'],
            'telefono'   => $data['telefono'],
            'contrasena' => $data['password'],
        ]);

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->route('ventas.index')->with('ok', 'Cuenta creada. ¡Bienvenido!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function verifyRecovery(Request $request)
    {
        $data = $request->validate([
            'telefono' => 'required|digits_between:7,15',
            'apellido' => 'required|string|max:100',
        ]);

        $usuario = Usuario::where('telefono', $data['telefono'])
            ->whereRaw('LOWER(apellido) = ?', [mb_strtolower($data['apellido'])])
            ->first();

        if (! $usuario) {
            return back()
                ->withErrors(['recuperacion' => 'Los datos no coinciden con una cuenta registrada.'])
                ->onlyInput('telefono');
        }

        $request->session()->put('password_reset_user_id', $usuario->id_usuario);
        $request->session()->put('password_reset_expires_at', now()->addMinutes(15)->timestamp);

        return redirect()->route('password.reset');
    }

    public function showResetPassword(Request $request)
    {
        if (! $this->canResetPassword($request)) {
            $request->session()->forget(['password_reset_user_id', 'password_reset_expires_at']);
            return redirect()->route('password.request')
                ->withErrors(['recuperacion' => 'La sesión de recuperación expiró. Inténtalo de nuevo.']);
        }

        return view('auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        if (! $this->canResetPassword($request)) {
            return redirect()->route('password.request')
                ->withErrors(['recuperacion' => 'La sesión de recuperación expiró. Inténtalo de nuevo.']);
        }

        $data = $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $usuario = Usuario::findOrFail($request->session()->get('password_reset_user_id'));
        $usuario->update([
            'contrasena' => Hash::make($data['password']),
        ]);

        $request->session()->forget(['password_reset_user_id', 'password_reset_expires_at']);
        $request->session()->regenerate();

        return redirect()->route('login')
            ->with('ok', 'Contraseña actualizada. Ya puedes iniciar sesión.');
    }

    private function canResetPassword(Request $request): bool
    {
        $id = $request->session()->get('password_reset_user_id');
        $expiresAt = (int) $request->session()->get('password_reset_expires_at', 0);

        return $id !== null && $expiresAt >= now()->timestamp;
    }
}
