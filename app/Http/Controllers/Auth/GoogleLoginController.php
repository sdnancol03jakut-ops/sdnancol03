<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\DriveUploadController;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class GoogleLoginController extends Controller
{
    /**
     * Redirect to Google OAuth provider.
     */
    public function redirectToGoogle(Request $request)
    {
        // Check if this is admin login
        $loginType = $request->get('type', 'user');
        
        if ($loginType === 'admin') {
            // Set flag in session to indicate admin login attempt
            $request->session()->put('admin_login_attempt', true);
        } else {
            // Clear admin login attempt flag for regular user login
            $request->session()->forget('admin_login_attempt');
        }
        
        return Socialite::driver('google')
            ->scopes(['openid', 'profile', 'email', 'https://www.googleapis.com/auth/drive.file'])
            ->redirect();
    }

    /**
     * Handle Google OAuth callback.
     */
    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Get user data from Google
            $email = $googleUser->getEmail();
            $name = $googleUser->getName();
            $avatar = $googleUser->getAvatar();
            $googleId = $googleUser->getId();
            
            // Get access token for Google Drive API
            $accessToken = $googleUser->token ?? null;
            $refreshToken = $googleUser->refreshToken ?? null;

            // Check if this is admin login attempt (from admin login page)
            $isAdminLogin = $request->session()->get('admin_login_attempt', false);
            
            // List of allowed admin emails
            $adminEmails = [
                'muhammad.tholhah510@admin.sd.belajar.id',
                'sdnancol03jakut@gmail.com'
            ];

            // If admin login attempt, verify email
            if ($isAdminLogin) {
                if (!in_array(strtolower($email), array_map('strtolower', $adminEmails))) {
                    // Clear admin login attempt flag
                    $request->session()->forget('admin_login_attempt');
                    
                    return redirect()->route('login')
                        ->with('error', 'KAMU BUKAN ADMIN')
                        ->with('login_type', 'admin');
                }
                // Email is valid admin email, set role to admin
                $userName = $name;
                $role = 'admin';
            } else {
                // Regular user login (guru)
                // Check if user exists in config/guru.php
                $users = config('guru.users', []);
                $user = collect($users)->firstWhere('email', $email);

                // If user exists in config, use their role and name
                if ($user) {
                    $userName = $user['name'];
                    $role = $user['role'] ?? 'guru';
                } else {
                    // If user doesn't exist in config, create new user with role guru
                    $userName = $name;
                    $role = 'guru';
                }
            }

            // Save Google login session
            $this->saveGoogleLoginSession($request, [
                'email' => $email,
                'name' => $userName,
                'role' => $role,
                'avatar' => $avatar,
                'google_id' => $googleId,
                'access_token' => $accessToken,
                'refresh_token' => $refreshToken,
            ]);

            // Create folder structure in Google Drive if access token is available and not created yet
            if ($accessToken && $role === 'guru') {
                // Check if folder structure already created (only create once)
                $folderCreated = $request->session()->get('user.folder_structure_created', false);
                
                if (!$folderCreated) {
                    try {
                        $driveController = new DriveUploadController();
                        $folderResult = $driveController->createUserFolderStructure($userName, $accessToken);
                        
                        if ($folderResult && isset($folderResult['main_folder_id'])) {
                            // Store folder ID in session for future use
                            $userSession = $request->session()->get('user', []);
                            $userSession['drive_folder_id'] = $folderResult['main_folder_id'];
                            $userSession['drive_folder_url'] = $folderResult['main_folder_url'] ?? null;
                            $userSession['folder_structure_created'] = true;
                            $request->session()->put('user', $userSession);
                            \Log::info('Folder structure created for user: ' . $userName);
                        }
                    } catch (\Exception $e) {
                        // Log error but don't block login
                        \Log::error('Error creating folder structure during login: ' . $e->getMessage());
                    }
                } else {
                    \Log::info('Folder structure already created for user: ' . $userName . ', skipping creation');
                }
            }

            // Clear admin login attempt flag after successful login
            $request->session()->forget('admin_login_attempt');

            // Redirect based on role
            if ($role === 'admin') {
                return redirect()->intended(route('profil'));
            } else {
                // For guru, redirect to guru-name page
                $guruName = strtolower(str_replace(' ', '-', $userName));
                return redirect()->intended(route('guru.name', ['name' => $guruName]));
            }
        } catch (\Exception $e) {
            // Log error for debugging
            \Log::error('Google OAuth Error: ' . $e->getMessage());
            
            // Clear admin login attempt flag on error
            $request->session()->forget('admin_login_attempt');
            
            return redirect()->route('login')
                ->with('error', 'Gagal login dengan Google. Silakan coba lagi.')
                ->with('login_type', $request->session()->get('admin_login_attempt') ? 'admin' : 'user');
        }
    }

    /**
     * Save Google login session data.
     *
     * @param Request $request
     * @param array $userData
     * @return void
     */
    protected function saveGoogleLoginSession(Request $request, array $userData)
    {
        // Store user data in session with Google login method
        $request->session()->put('user', [
            'email' => $userData['email'],
            'name' => $userData['name'],
            'role' => $userData['role'] ?? 'guru',
            'avatar' => $userData['avatar'] ?? null,
            'google_id' => $userData['google_id'] ?? null,
            'login_method' => 'google',
            'login_time' => now()->toDateTimeString(),
        ]);

        // Store additional Google session data with access token
        $request->session()->put('google_session', [
            'authenticated' => true,
            'login_time' => now()->toDateTimeString(),
            'last_activity' => now()->toDateTimeString(),
            'access_token' => $userData['access_token'] ?? null,
            'refresh_token' => $userData['refresh_token'] ?? null,
            'token_expires_at' => $userData['access_token'] ? now()->addHour()->toDateTimeString() : null,
        ]);

        // Regenerate session ID for security
        $request->session()->regenerate();
    }
}

