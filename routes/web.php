<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\GoogleLoginController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Google OAuth Routes
Route::get('/auth/google', [GoogleLoginController::class, 'redirectToGoogle'])->name('google.login')->middleware('guest');
Route::get('/auth/google/callback', [GoogleLoginController::class, 'handleGoogleCallback'])->name('google.callback');

// Protected Routes (require authentication)
Route::middleware(['auth'])->group(function () {
    Route::get('/', function () {
        // Check if user is admin, if not redirect to their guru page
        $user = session('user');
        if ($user && ($user['role'] ?? 'guru') === 'guru') {
            $guruName = strtolower(str_replace(' ', '-', $user['name']));
            return redirect()->route('guru.name', ['name' => $guruName]);
        }
        
        // Get Google session data for admin
        $googleSession = session('google_session');
        $googleAccessToken = $googleSession['access_token'] ?? null;
        
        return view('profil', [
            'googleAccessToken' => $googleAccessToken,
            'parentFolderId' => '13YFnlwBIB85dTZvsOiJ1UuaYkvxBWskQ',
            'parentFolderUrl' => 'https://drive.google.com/drive/folders/13YFnlwBIB85dTZvsOiJ1UuaYkvxBWskQ?usp=sharing'
        ]);
    })->name('profil');

    // Guru page route
    Route::get('/guru/{name}', function ($name) {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }
        
        // Verify that the name matches the logged in user
        $guruName = strtolower(str_replace(' ', '-', $user['name']));
        if ($guruName !== $name && ($user['role'] ?? 'guru') !== 'admin') {
            return redirect()->route('guru.name', ['name' => $guruName]);
        }
        
        // Get Google session data if user logged in with Google
        $googleSession = session('google_session');
        $googleAccessToken = $googleSession['access_token'] ?? null;
        $driveFolderId = $user['drive_folder_id'] ?? null;
        $driveFolderUrl = $user['drive_folder_url'] ?? null;
        $folderStructureCreated = $user['folder_structure_created'] ?? false;
        
        return view('guru-name', [
            'guruName' => $user['name'],
            'guruEmail' => $user['email'],
            'guruAvatar' => $user['avatar'] ?? null,
            'googleAccessToken' => $googleAccessToken,
            'loginMethod' => $user['login_method'] ?? 'regular',
            'driveFolderId' => $driveFolderId,
            'driveFolderUrl' => $driveFolderUrl,
        ]);
    })->name('guru.name');

    Route::get('/drive', function () {
        $menuName = request('menu', 'Dokumen');
        $guruName = request('guru', '');
        $folderIdParam = request('folder_id', '');
        $originalLink = request('link', '');
        
        // Get user session to check role
        $user = session('user');
        $userRole = $user['role'] ?? 'guru';
        
        // Set back URL based on user role and context
        // Priority: 1. Use 'back' parameter if provided, 2. Check if admin, 3. Use guru page
        if (request()->has('back') && !empty(request('back'))) {
            // Use the back URL from request (e.g., when admin clicks from dialog)
            $backUrl = request('back');
        } elseif ($userRole === 'admin') {
            // Admin should always go back to profil page
            $backUrl = route('profil');
        } elseif (!empty($guruName)) {
            // Regular guru accessing their own page
            $guruNameSlug = strtolower(str_replace(' ', '-', $guruName));
            $backUrl = route('guru.name', ['name' => $guruNameSlug]);
        } else {
            // Default fallback
            $backUrl = route('profil');
        }
        $driveLink = '';
        $folderId = '';
        
        // Priority: use folder_id parameter if provided, otherwise extract from link
        if (!empty($folderIdParam)) {
            $folderId = $folderIdParam;
            $driveLink = 'https://drive.google.com/embeddedfolderview?id=' . $folderId;
        } elseif (!empty($originalLink)) {
            // If it's a folder link, convert to embed format
            if (strpos($originalLink, 'drive.google.com/drive/folders/') !== false) {
                // Extract folder ID from folder link
                preg_match('/\/folders\/([a-zA-Z0-9_-]+)/', $originalLink, $matches);
                if (isset($matches[1])) {
                    $folderId = $matches[1];
                    // Convert folder link to embeddable format
                    $driveLink = 'https://drive.google.com/embeddedfolderview?id=' . $folderId;
                }
            } elseif (strpos($originalLink, 'drive.google.com/file/d/') !== false) {
                // Extract file ID from sharing link
                preg_match('/\/file\/d\/([a-zA-Z0-9_-]+)/', $originalLink, $matches);
                if (isset($matches[1])) {
                    $fileId = $matches[1];
                    $driveLink = 'https://drive.google.com/file/d/' . $fileId . '/preview';
                }
            } elseif (strpos($originalLink, 'drive.google.com/open?id=') !== false) {
                // Extract file ID from open link
                preg_match('/\?id=([a-zA-Z0-9_-]+)/', $originalLink, $matches);
                if (isset($matches[1])) {
                    $fileId = $matches[1];
                    $driveLink = 'https://drive.google.com/file/d/' . $fileId . '/preview';
                }
            }
        }
        
        // Get Google session data if user logged in with Google
        $user = session('user');
        $googleSession = session('google_session');
        $googleAccessToken = $googleSession['access_token'] ?? null;
        $loginMethod = $user['login_method'] ?? 'regular';
        
        return view('drive', [
            'menuName' => $menuName,
            'guruName' => $guruName,
            'driveLink' => $driveLink,
            'originalLink' => $originalLink,
            'folderId' => $folderId,
            'backUrl' => $backUrl,
            'googleAccessToken' => $googleAccessToken,
            'loginMethod' => $loginMethod,
        ]);
    })->name('drive');

    // Upload file to Google Drive
    Route::post('/drive/upload', [App\Http\Controllers\DriveUploadController::class, 'upload'])->name('drive.upload');
    
    // Delete file from Google Drive
    Route::post('/drive/delete', [App\Http\Controllers\DriveUploadController::class, 'delete'])->name('drive.delete');
    
    // List files from Google Drive folder
    Route::post('/drive/list-files', [App\Http\Controllers\DriveUploadController::class, 'listFiles'])->name('drive.list-files');
    
    // Create folder in Google Drive
    Route::post('/drive/create-folder', [App\Http\Controllers\DriveUploadController::class, 'createFolder'])->name('drive.create-folder');
    
    // Get menu folder ID
    Route::post('/drive/get-menu-folder', [App\Http\Controllers\DriveUploadController::class, 'getMenuFolder'])->name('drive.get-menu-folder');
    
    // Get teachers progress from Google Drive
    Route::post('/drive/get-teachers-progress', [App\Http\Controllers\DriveUploadController::class, 'getTeachersProgress'])->name('drive.get-teachers-progress');
    
    // Upload teacher profile photo
    Route::post('/teacher/upload-photo', [App\Http\Controllers\TeacherPhotoController::class, 'upload'])->name('teacher.upload-photo');
    
    // Get teacher photo
    Route::get('/teacher/get-photo', [App\Http\Controllers\TeacherPhotoController::class, 'getPhoto'])->name('teacher.get-photo');

    // Debug: Check session data (untuk testing)
    Route::get('/check-session', function (Request $request) {
        return view('debug.session-check', [
            'userSession' => session('user'),
            'googleSession' => session('google_session'),
            'rememberMe' => session('remember_me'),
            'allSession' => $request->session()->all(),
        ]);
    })->name('check.session');

    // Admin: Display token and login info as text
    Route::get('/admin/token-info', function (Request $request) {
        $user = session('user');
        $googleSession = session('google_session');
        
        // Check if user is admin
        if (!$user || ($user['role'] ?? 'guru') !== 'admin') {
            return response('UNAUTHORIZED: Anda bukan admin', 403)
                ->header('Content-Type', 'text/plain; charset=utf-8');
        }

        // Build text content
        $content = "=== INFORMASI LOGIN ADMIN ===\n\n";
        $content .= "Status Login: SUKSES\n";
        $content .= "Waktu: " . date('Y-m-d H:i:s') . "\n\n";
        
        $content .= "--- Data User ---\n";
        $content .= "Email: " . ($user['email'] ?? 'N/A') . "\n";
        $content .= "Nama: " . ($user['name'] ?? 'N/A') . "\n";
        $content .= "Role: " . ($user['role'] ?? 'N/A') . "\n";
        $content .= "Login Method: " . ($user['login_method'] ?? 'N/A') . "\n";
        $content .= "Login Time: " . ($user['login_time'] ?? 'N/A') . "\n\n";
        
        if ($googleSession) {
            $content .= "--- Google Session ---\n";
            $content .= "Authenticated: " . ($googleSession['authenticated'] ? 'YES' : 'NO') . "\n";
            $content .= "Login Time: " . ($googleSession['login_time'] ?? 'N/A') . "\n";
            $content .= "Last Activity: " . ($googleSession['last_activity'] ?? 'N/A') . "\n";
            $content .= "Token Expires At: " . ($googleSession['token_expires_at'] ?? 'N/A') . "\n\n";
            
            $content .= "--- Access Token ---\n";
            if (isset($googleSession['access_token']) && !empty($googleSession['access_token'])) {
                $content .= "Token: " . $googleSession['access_token'] . "\n";
                $content .= "Token Length: " . strlen($googleSession['access_token']) . " characters\n";
            } else {
                $content .= "Token: TIDAK TERSEDIA\n";
            }
            $content .= "\n";
            
            if (isset($googleSession['refresh_token']) && !empty($googleSession['refresh_token'])) {
                $content .= "--- Refresh Token ---\n";
                $content .= "Refresh Token: " . $googleSession['refresh_token'] . "\n";
                $content .= "Refresh Token Length: " . strlen($googleSession['refresh_token']) . " characters\n\n";
            }
        } else {
            $content .= "--- Google Session ---\n";
            $content .= "Status: TIDAK TERSEDIA\n";
            $content .= "Catatan: Login tidak menggunakan Google OAuth\n\n";
        }
        
        $content .= "--- Informasi Tambahan ---\n";
        $content .= "Session ID: " . $request->session()->getId() . "\n";
        $content .= "IP Address: " . $request->ip() . "\n";
        $content .= "User Agent: " . ($request->userAgent() ?? 'N/A') . "\n";
        
        return response($content, 200)
            ->header('Content-Type', 'text/plain; charset=utf-8')
            ->header('Content-Disposition', 'inline; filename="token-info.txt"');
    })->name('admin.token-info');
});
