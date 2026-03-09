<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $credentials = array_map('trim', $request->only('username', 'password'));

        logger()->info('Login attempt', ['host'=>$request->getHost(), 'credentials'=>$credentials]);

        if (Auth::attempt($credentials)) {
            logger()->info('Auth attempt successful', ['user_id' => Auth::id(), 'session_id' => session()->getId()]);
            $request->session()->regenerate();
            logger()->info('Session regenerated', ['new_session_id' => session()->getId()]);

            // redirect based on role (dashboard view itself is role-aware)
            $user = Auth::user();
            $redirect = '/dashboard';
            // you can customize per-role URIs if needed
            if ($user->role === 'admin') {
                $redirect = '/dashboard';
            } elseif ($user->role === 'kasir') {
                $redirect = '/dashboard';
            } elseif ($user->role === 'pemilik') {
                $redirect = '/dashboard';
            }

            logger()->info('Redirecting to', ['url' => $redirect]);
            $response = redirect()->intended($redirect);
            // if intended URL is login itself, override to dashboard
            if (session()->get('url.intended') === url('/login')) {
                $response = redirect($redirect);
            }
            return $response->with('success', 'Login berhasil! Mengalihkan ke dashboard...');
        }

        logger()->info('Auth attempt failed');

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,kasir,pemilik',
        ]);

        User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    // Password Reset Methods
    public function showForgotPasswordForm()
    {
        return view('auth.forgot_password');
    }

    public function sendPasswordReset(Request $request)
    {
        $request->validate([
            'username' => 'required|exists:users,username',
        ], [
            'username.exists' => 'Username tidak ditemukan.',
        ]);

        $user = User::where('username', $request->username)->first();

        if (!$user || !$user->email) {
            return back()->withErrors(['username' => 'Username tidak memiliki email terdaftar. Hubungi administrator.']);
        }

        // Generate reset token
        $resetToken = Str::random(64);
        $user->update([
            'password_reset_token' => $resetToken,
            'password_reset_expires_at' => now()->addHours(24),
        ]);

        // Dalam production, ini akan mengirim email
        // Untuk sekarang, kita buat URL reset password yang bisa dibagikan
        $resetUrl = route('password.reset', ['token' => $resetToken, 'username' => $user->username]);

        // Log the reset URL untuk development
        logger()->info('Password reset requested for user: ' . $user->username . ' - Reset URL: ' . $resetUrl);

        return back()->with('status', 'Link reset password telah digenerated. URL: ' . url($resetUrl));
    }

    public function showResetPasswordForm($token)
    {
        $user = User::where('password_reset_token', $token)->first();

        if (!$user || !$user->password_reset_expires_at || $user->password_reset_expires_at < now()) {
            return redirect('/login')->withErrors(['token' => 'Link reset password tidak valid atau telah kadaluarsa.']);
        }

        return view('auth.reset_password', [
            'token' => $token,
            'username' => $user->username,
        ]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'username' => 'required|exists:users,username',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::where('username', $request->username)
                    ->where('password_reset_token', $request->token)
                    ->first();

        if (!$user || !$user->password_reset_expires_at || $user->password_reset_expires_at < now()) {
            return back()->withErrors(['token' => 'Link reset password tidak valid atau telah kadaluarsa.']);
        }

        // Update password dan hapus token
        $user->update([
            'password' => Hash::make($request->password),
            'password_reset_token' => null,
            'password_reset_expires_at' => null,
        ]);

        return redirect('/login')->with('success', 'Password berhasil direset. Silakan login dengan password baru.');
    }
}

