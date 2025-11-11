<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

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

