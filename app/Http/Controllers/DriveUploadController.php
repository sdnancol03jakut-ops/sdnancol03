<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DriveUploadController extends Controller
{
    /**
     * Upload file to Google Drive using access token from client
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240', // Max 10MB
            'folder_id' => 'required|string',
            'access_token' => 'required|string',
        ]);

        $file = $request->file('file');
        $folderId = $request->input('folder_id');
        $accessToken = $request->input('access_token');
        $fileName = $file->getClientOriginalName();
        $mimeType = $file->getMimeType();
        $fileContent = file_get_contents($file->getRealPath());

        try {
            // First, create the file metadata
            $metadata = [
                'name' => $fileName,
                'parents' => [$folderId]
            ];

            // Upload using multipart/related
            $boundary = '----WebKitFormBoundary' . uniqid();
            $delimiter = "\r\n--" . $boundary . "\r\n";
            $closeDelimiter = "\r\n--" . $boundary . "--\r\n";

            $body = '';
            $body .= '--' . $boundary . "\r\n";
            $body .= 'Content-Type: application/json; charset=UTF-8' . "\r\n\r\n";
            $body .= json_encode($metadata) . "\r\n";
            $body .= '--' . $boundary . "\r\n";
            $body .= 'Content-Type: ' . $mimeType . "\r\n\r\n";
            $body .= $fileContent . "\r\n";
            $body .= '--' . $boundary . '--';

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'multipart/related; boundary=' . $boundary,
            ])->withBody($body, 'multipart/related; boundary=' . $boundary)
            ->post('https://www.googleapis.com/upload/drive/v3/files?uploadType=multipart');

            if ($response->successful()) {
                $fileData = $response->json();
                
                return response()->json([
                    'success' => true,
                    'message' => 'File berhasil diupload!',
                    'file_id' => $fileData['id'] ?? null,
                    'file_name' => $fileName
                ]);
            } else {
                $error = $response->json();
                $errorMessage = 'Gagal upload file';
                if (isset($error['error']['message'])) {
                    $errorMessage = $error['error']['message'];
                } elseif (isset($error['error'])) {
                    $errorMessage = is_string($error['error']) ? $error['error'] : json_encode($error['error']);
                }
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 400);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create folder in Google Drive using access token from client
     */
    public function createFolder(Request $request)
    {
        $request->validate([
            'folder_name' => 'required|string|max:255',
            'parent_folder_id' => 'required|string',
            'access_token' => 'required|string',
        ]);

        $folderName = $request->input('folder_name');
        $parentFolderId = $request->input('parent_folder_id');
        $accessToken = $request->input('access_token');

        try {
            // Create folder metadata
            $metadata = [
                'name' => $folderName,
                'mimeType' => 'application/vnd.google-apps.folder',
                'parents' => [$parentFolderId]
            ];

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ])->post('https://www.googleapis.com/drive/v3/files', $metadata);

            if ($response->successful()) {
                $folderData = $response->json();
                
                return response()->json([
                    'success' => true,
                    'message' => 'Folder berhasil dibuat!',
                    'folder_id' => $folderData['id'] ?? null,
                    'folder_name' => $folderName,
                    'folder_url' => 'https://drive.google.com/drive/folders/' . ($folderData['id'] ?? '')
                ]);
            } else {
                $error = $response->json();
                $errorMessage = 'Gagal membuat folder';
                if (isset($error['error']['message'])) {
                    $errorMessage = $error['error']['message'];
                } elseif (isset($error['error'])) {
                    $errorMessage = is_string($error['error']) ? $error['error'] : json_encode($error['error']);
                }
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 400);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create folder structure for user automatically
     * Creates main folder with user's name and subfolders for menu items
     */
    public function createUserFolderStructure($userName, $accessToken, $parentFolderId = '13YFnlwBIB85dTZvsOiJ1UuaYkvxBWskQ')
    {
        try {
            // Menu items that will be created as subfolders
            $menuItems = [
                'DAFTAR HADIR',
                'KKTP',
                'JURNAL',
                'MODUL PEMBELAJARAN',
                'ARSIP SOAL',
                'DAFTAR NILAI',
                'BAHAN AJAR',
                'LAYANAN BK',
                'PROTA - PROMES',
                'CAPAIAN & TUJUAN PEMBELAJARAN'
            ];

            // Check if main folder already exists
            $mainFolderId = $this->findFolderByName($userName, $parentFolderId, $accessToken);
            
            if (!$mainFolderId) {
                // Create main folder with user's name
                $mainFolderId = $this->createFolderInDrive($userName, $parentFolderId, $accessToken);
                
                if (!$mainFolderId) {
                    \Log::error('Failed to create main folder for user: ' . $userName);
                    return false;
                }
                
                \Log::info('Main folder created for user: ' . $userName . ' with ID: ' . $mainFolderId);
            } else {
                \Log::info('Main folder already exists for user: ' . $userName . ' with ID: ' . $mainFolderId);
            }

            // Create subfolders for each menu item
            $createdFolders = [];
            foreach ($menuItems as $menuItem) {
                // Check if subfolder already exists
                $subFolderId = $this->findFolderByName($menuItem, $mainFolderId, $accessToken);
                
                if (!$subFolderId) {
                    $subFolderId = $this->createFolderInDrive($menuItem, $mainFolderId, $accessToken);
                    if ($subFolderId) {
                        $createdFolders[] = $menuItem;
                        \Log::info('Subfolder created: ' . $menuItem . ' with ID: ' . $subFolderId);
                    }
                } else {
                    \Log::info('Subfolder already exists: ' . $menuItem);
                }
            }

            return [
                'success' => true,
                'main_folder_id' => $mainFolderId,
                'main_folder_name' => $userName,
                'created_folders' => $createdFolders,
                'main_folder_url' => 'https://drive.google.com/drive/folders/' . $mainFolderId
            ];
        } catch (\Exception $e) {
            \Log::error('Error creating user folder structure: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Create a folder in Google Drive
     */
    protected function createFolderInDrive($folderName, $parentFolderId, $accessToken)
    {
        try {
            $metadata = [
                'name' => $folderName,
                'mimeType' => 'application/vnd.google-apps.folder',
                'parents' => [$parentFolderId]
            ];

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ])->post('https://www.googleapis.com/drive/v3/files', $metadata);

            if ($response->successful()) {
                $folderData = $response->json();
                return $folderData['id'] ?? null;
            } else {
                \Log::error('Failed to create folder: ' . $folderName . ' - ' . $response->body());
                return null;
            }
        } catch (\Exception $e) {
            \Log::error('Exception creating folder: ' . $folderName . ' - ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Find folder by name in parent folder
     */
    protected function findFolderByName($folderName, $parentFolderId, $accessToken)
    {
        try {
            // Escape single quotes in folder name for query
            $escapedName = str_replace("'", "\\'", $folderName);
            
            // Search for folder with exact name in parent folder
            $query = "name='{$escapedName}' and '{$parentFolderId}' in parents and mimeType='application/vnd.google-apps.folder' and trashed=false";
            
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $accessToken,
            ])->get('https://www.googleapis.com/drive/v3/files', [
                'q' => $query,
                'fields' => 'files(id,name)'
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if (!empty($data['files']) && count($data['files']) > 0) {
                    return $data['files'][0]['id'];
                }
            }
            return null;
        } catch (\Exception $e) {
            \Log::error('Error finding folder: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get folder ID by menu name for current user
     */
    public function getMenuFolder(Request $request)
    {
        $request->validate([
            'menu_name' => 'required|string',
        ]);

        $menuName = $request->input('menu_name');
        $user = session('user');
        $googleSession = session('google_session');
        $accessToken = $googleSession['access_token'] ?? null;

        if (!$user || !$accessToken) {
            return response()->json([
                'success' => false,
                'message' => 'User not authenticated or no access token'
            ], 401);
        }

        $userSession = session('user', []);
        $mainFolderId = $userSession['drive_folder_id'] ?? null;
        
        if (!$mainFolderId) {
            return response()->json([
                'success' => false,
                'message' => 'Main folder not found. Please login again with Google account.'
            ], 404);
        }

        try {
            // Find subfolder by menu name
            $subFolderId = $this->findFolderByName($menuName, $mainFolderId, $accessToken);
            
            if ($subFolderId) {
                return response()->json([
                    'success' => true,
                    'folder_id' => $subFolderId,
                    'folder_name' => $menuName,
                    'folder_url' => 'https://drive.google.com/drive/folders/' . $subFolderId,
                    'embed_url' => 'https://drive.google.com/embeddedfolderview?id=' . $subFolderId
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Folder tidak ditemukan: ' . $menuName
                ], 404);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}

