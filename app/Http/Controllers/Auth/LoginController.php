<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('login');
    }

    /**
     * Handle a login request to the application.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $email = $request->input('email');
        $password = $request->input('password');
        $remember = $request->filled('remember');

        // Get users from config file
        $users = config('guru.users', []);

        // Find user by email
        $user = collect($users)->firstWhere('email', $email);

        // Check if user exists and password matches
        if ($user && Hash::check($password, $user['password'])) {
            // Only allow admin to login with email/password
            $role = $user['role'] ?? 'guru';
            if ($role !== 'admin') {
                throw ValidationException::withMessages([
                    'email' => ['Login dengan email/password hanya untuk admin. Silakan gunakan login dengan Google.'],
                ]);
            }

            // Store user data in session
            $request->session()->put('user', [
                'email' => $user['email'],
                'name' => $user['name'],
                'role' => $role,
            ]);

            // Regenerate session ID for security
            $request->session()->regenerate();

            // Set remember me cookie if needed
            if ($remember) {
                $request->session()->put('remember_me', true);
            }

            // Redirect admin to profil page
            return redirect()->intended(route('profil'));
        }

        throw ValidationException::withMessages([
            'email' => ['Email atau password yang Anda masukkan salah.'],
        ]);
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        // Get login method before clearing session
        $loginMethod = $request->session()->get('user.login_method', null);
        
        // Clear login session (handles both regular and Google login)
        $this->clearLoginSession($request);

        // If user logged in with Google, show logout page that clears localStorage
        if ($loginMethod === 'google') {
            return view('auth.google-logout');
        }

        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }

    /**
     * Clear login session data.
     * Removes all session data related to user authentication.
     *
     * @param Request $request
     * @return void
     */
    protected function clearLoginSession(Request $request)
    {
        // Clear user session data
        $request->session()->forget('user');
        
        // Clear Google session data if exists
        $request->session()->forget('google_session');
        
        // Clear remember me cookie
        $request->session()->forget('remember_me');
        
        // Invalidate and regenerate session for security
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}

