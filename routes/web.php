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
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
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
        return view('profil');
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
        
        // Set back URL to guru page if guru name is provided
        if (!empty($guruName)) {
            $guruNameSlug = strtolower(str_replace(' ', '-', $guruName));
            $backUrl = route('guru.name', ['name' => $guruNameSlug]);
        } else {
            $backUrl = request('back', route('profil'));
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

    // Debug: Check session data (untuk testing)
    Route::get('/check-session', function (Request $request) {
        return view('debug.session-check', [
            'userSession' => session('user'),
            'googleSession' => session('google_session'),
            'rememberMe' => session('remember_me'),
            'allSession' => $request->session()->all(),
        ]);
    })->name('check.session');
});
