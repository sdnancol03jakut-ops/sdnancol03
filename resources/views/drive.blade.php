<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Google Drive - {{ $menuName ?? 'Dokumen' }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            background-attachment: fixed;
            overflow: hidden;
            position: relative;
        }

        /* Animated background elements */
        body::before {
            content: '';
            position: fixed;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -200px;
            right: -200px;
            animation: float 20s ease-in-out infinite;
            z-index: 0;
        }

        body::after {
            content: '';
            position: fixed;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            bottom: -150px;
            left: -150px;
            animation: float 15s ease-in-out infinite reverse;
            z-index: 0;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(120deg); }
            66% { transform: translate(-20px, 20px) rotate(240deg); }
        }

        .header {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            color: #2d3748;
            padding: 20px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            z-index: 100;
            position: relative;
            border-bottom: 4px solid transparent;
            border-image: linear-gradient(90deg, #667eea 0%, #764ba2 100%) 1;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .back-button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 12px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
        }

        .back-button::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .back-button:hover::before {
            width: 300px;
            height: 300px;
        }

        .back-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .upload-button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 10px 24px;
            border-radius: 12px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
        }

        .upload-button::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .upload-button:hover::before {
            width: 300px;
            height: 300px;
        }

        .upload-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .upload-button:active {
            transform: translateY(0);
        }

        .upload-button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .file-input {
            display: none;
        }

        .menu-title {
            font-size: 22px;
            font-weight: 800;
            color: #2d3748;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .guru-name {
            font-size: 14px;
            font-weight: 500;
            color: #718096;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .guru-name::before {
            content: '👤';
            font-size: 14px;
        }

        .drive-container {
            width: 100%;
            height: calc(100vh - 80px);
            position: relative;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px 24px 0 0;
            margin: 0 16px;
            box-shadow: 0 -4px 24px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .drive-iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        .loading {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: #718096;
        }

        .loading-spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #e5e7eb;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 16px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .error-message {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: #ef4444;
            padding: 32px;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            max-width: 500px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
            border: 2px solid #fee2e2;
        }

        .error-message h3 {
            margin-bottom: 12px;
            color: #dc2626;
            font-size: 20px;
            font-weight: 700;
        }

        /* Drag and Drop Overlay */
        .drag-drop-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(102, 126, 234, 0.95);
            z-index: 1000;
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .drag-drop-overlay.active {
            display: flex;
            pointer-events: all;
        }

        .drag-drop-content {
            text-align: center;
            color: white;
        }

        .drag-drop-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 24px;
            opacity: 0.9;
        }

        .drag-drop-text {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .drag-drop-hint {
            font-size: 16px;
            opacity: 0.9;
        }

        /* Upload Progress */
        .upload-progress {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            padding: 20px 28px;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.25);
            z-index: 1001;
            min-width: 320px;
            display: none;
            border: 1px solid rgba(102, 126, 234, 0.2);
        }

        .upload-progress.active {
            display: block;
        }

        .upload-progress-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .upload-progress-title {
            font-weight: 600;
            color: #2d3748;
            font-size: 14px;
        }

        .upload-progress-close {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: #718096;
            padding: 0;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .upload-progress-bar {
            width: 100%;
            height: 8px;
            background: #e5e7eb;
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 10px;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .upload-progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            width: 0%;
            transition: width 0.3s ease;
            box-shadow: 0 2px 4px rgba(102, 126, 234, 0.3);
        }

        .upload-progress-info {
            font-size: 12px;
            color: #718096;
        }

        .upload-progress-message {
            margin-top: 8px;
            padding: 8px;
            border-radius: 6px;
            font-size: 12px;
        }

        .upload-progress-message.success {
            background: #d1fae5;
            color: #065f46;
        }

        .upload-progress-message.error {
            background: #fee2e2;
            color: #991b1b;
        }

        @media (max-width: 768px) {
            .header {
                padding: 16px 20px;
                flex-wrap: wrap;
            }

            .header-left {
                flex: 1;
                min-width: 0;
            }

            .header-right {
                width: 100%;
                justify-content: flex-end;
                margin-top: 12px;
            }

            .menu-title {
                font-size: 18px;
            }

            .guru-name {
                font-size: 12px;
            }

            .back-button {
                padding: 8px 16px;
                font-size: 13px;
            }

            .upload-button {
                padding: 8px 20px;
                font-size: 13px;
            }

            .drive-container {
                margin: 0;
                border-radius: 0;
                height: calc(100vh - 80px);
            }

            .upload-progress {
                bottom: 16px;
                right: 16px;
                left: 16px;
                min-width: auto;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <a href="{{ $backUrl ?? route('profil') }}" class="back-button">
                <span>←</span> Kembali
            </a>
            <div>
                <div class="menu-title">{{ $menuName ?? 'Dokumen' }}</div>
                @if(isset($guruName) && !empty($guruName))
                <div class="guru-name">{{ $guruName }}</div>
                @endif
            </div>
        </div>
        @if(isset($folderId) && !empty($folderId))
        <div class="header-right">
            <input type="file" id="fileInput" class="file-input" multiple>
            <button type="button" class="upload-button" id="uploadButton">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="17 8 12 3 7 8"></polyline>
                    <line x1="12" y1="3" x2="12" y2="15"></line>
                </svg>
                Upload File
            </button>
        </div>
        @endif
    </div>

    <div class="drive-container" id="driveContainer">
        @if(isset($driveLink) && !empty($driveLink))
            <div class="loading" id="loading">
                <div class="loading-spinner"></div>
                <p>Memuat dokumen...</p>
            </div>
            <iframe 
                class="drive-iframe" 
                id="driveFrame"
                src="{{ $driveLink }}"
                allow="autoplay"
                onload="document.getElementById('loading').style.display='none'"
            ></iframe>
        @else
            <div class="error-message">
                <h3>Link Tidak Ditemukan</h3>
                <p>Link Google Drive tidak tersedia untuk menu ini.</p>
                <a href="{{ $backUrl ?? route('profil') }}" class="back-button" style="margin-top: 16px; display: inline-block;">
                    Kembali
                </a>
            </div>
        @endif
    </div>

    <!-- Drag and Drop Overlay -->
    @if(isset($folderId) && !empty($folderId))
    <div class="drag-drop-overlay" id="dragDropOverlay">
        <div class="drag-drop-content">
            <svg class="drag-drop-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
            </svg>
            <div class="drag-drop-text">Lepaskan file di sini untuk upload</div>
            <div class="drag-drop-hint">File akan langsung terkirim ke folder Google Drive</div>
        </div>
    </div>

    <!-- Upload Progress -->
    <div class="upload-progress" id="uploadProgress">
        <div class="upload-progress-header">
            <div class="upload-progress-title">Mengupload file...</div>
            <button class="upload-progress-close" id="closeProgress">×</button>
        </div>
        <div class="upload-progress-bar">
            <div class="upload-progress-fill" id="progressFill"></div>
        </div>
        <div class="upload-progress-info" id="progressInfo">0%</div>
        <div class="upload-progress-message" id="progressMessage" style="display: none;"></div>
    </div>
    @endif

    <script>
        // Handle iframe load error
        const iframe = document.getElementById('driveFrame');
        if (iframe) {
            iframe.addEventListener('error', function() {
                document.getElementById('loading').style.display = 'none';
                const errorDiv = document.createElement('div');
                errorDiv.className = 'error-message';
                errorDiv.innerHTML = `
                    <h3>Gagal Memuat Dokumen</h3>
                    <p>Terjadi kesalahan saat memuat dokumen dari Google Drive.</p>
                    <a href="{{ $backUrl ?? route('profil') }}" class="back-button" style="margin-top: 16px; display: inline-block;">
                        Kembali
                    </a>
                `;
                document.querySelector('.drive-container').appendChild(errorDiv);
            });
        }

        @if(isset($folderId) && !empty($folderId))
        // Drag and Drop Upload to Google Drive
        const CLIENT_ID = '{{ config("services.google.client_id") }}';
        const SCOPES = 'https://www.googleapis.com/auth/drive.file';
        const FOLDER_ID = '{{ $folderId }}';
        const UPLOAD_URL = '{{ route("drive.upload") }}';

        console.log('Drive Upload Initialized:', {
            CLIENT_ID: CLIENT_ID,
            FOLDER_ID: FOLDER_ID,
            UPLOAD_URL: UPLOAD_URL
        });

        let tokenClient;
        let accessToken = null;
        const dragDropOverlay = document.getElementById('dragDropOverlay');
        const driveContainer = document.getElementById('driveContainer');
        const uploadProgress = document.getElementById('uploadProgress');
        const progressFill = document.getElementById('progressFill');
        const progressInfo = document.getElementById('progressInfo');
        const progressMessage = document.getElementById('progressMessage');
        const closeProgress = document.getElementById('closeProgress');

        // Validate required elements
        if (!dragDropOverlay || !driveContainer || !uploadProgress) {
            console.error('Required elements not found:', {
                dragDropOverlay: !!dragDropOverlay,
                driveContainer: !!driveContainer,
                uploadProgress: !!uploadProgress
            });
        }

        // Check for access token from session or localStorage
        const LOGIN_METHOD = '{{ $loginMethod ?? "regular" }}';
        const GOOGLE_ACCESS_TOKEN = @json($googleAccessToken ?? null);
        
        // Priority: use token from session if user logged in with Google
        if (LOGIN_METHOD === 'google' && GOOGLE_ACCESS_TOKEN) {
            accessToken = GOOGLE_ACCESS_TOKEN;
            console.log('Using access token from Google login session');
            // Also store in localStorage for consistency
            localStorage.setItem('google_access_token', accessToken);
            localStorage.setItem('google_token_expiry', (Date.now() + 3600000).toString());
        } else {
            // Check localStorage for stored token
            const storedToken = localStorage.getItem('google_access_token');
            const tokenExpiry = localStorage.getItem('google_token_expiry');
            
            if (storedToken && tokenExpiry && Date.now() < parseInt(tokenExpiry)) {
                accessToken = storedToken;
                console.log('Using stored access token from localStorage');
            } else {
                console.log('No valid stored token, will request authorization');
            }
        }

        // Initialize Google OAuth
        function gsiLoaded() {
            console.log('Google Sign-In script loaded');
            
            if (typeof google === 'undefined' || !google.accounts) {
                console.error('Google accounts API not available');
                showProgressMessage('Gagal memuat Google Sign-In. Pastikan koneksi internet aktif.', 'error');
                return;
            }

            try {
                tokenClient = google.accounts.oauth2.initTokenClient({
                    client_id: CLIENT_ID,
                    scope: SCOPES,
                    callback: (response) => {
                        console.log('OAuth callback:', response);
                        if (response.error) {
                            console.error('OAuth error:', response.error);
                            showProgressMessage('Gagal authorize: ' + response.error + '. Pastikan redirect URI sudah dikonfigurasi di Google Cloud Console.', 'error');
                            return;
                        }
                        accessToken = response.access_token;
                        // Store token for 1 hour (3600 seconds)
                        localStorage.setItem('google_access_token', accessToken);
                        localStorage.setItem('google_token_expiry', (Date.now() + 3600000).toString());
                        console.log('Access token stored');
                        // Try to upload if file is selected
                        if (pendingFile) {
                            console.log('Uploading pending file:', pendingFile.name);
                            uploadFile(pendingFile);
                            pendingFile = null;
                        }
                    },
                });
                console.log('Token client initialized');
            } catch (error) {
                console.error('Error initializing token client:', error);
                showProgressMessage('Gagal menginisialisasi Google OAuth: ' + error.message, 'error');
            }
        }

        // Load Google OAuth script
        window.gsiLoaded = gsiLoaded;
        const script = document.createElement('script');
        script.src = 'https://accounts.google.com/gsi/client';
        script.async = true;
        script.defer = true;
        script.onload = gsiLoaded;
        script.onerror = function() {
            console.error('Failed to load Google Sign-In script');
            showProgressMessage('Gagal memuat Google Sign-In script. Pastikan koneksi internet aktif.', 'error');
        };
        document.head.appendChild(script);

        let pendingFile = null;

        // Upload button handler
        const uploadButton = document.getElementById('uploadButton');
        const fileInput = document.getElementById('fileInput');
        
        if (uploadButton && fileInput) {
            // Click button to trigger file input
            uploadButton.addEventListener('click', () => {
                fileInput.click();
            });

            // Handle file selection
            fileInput.addEventListener('change', (e) => {
                const files = e.target.files;
                if (files.length > 0) {
                    handleFiles(files);
                    // Reset input so same file can be selected again
                    fileInput.value = '';
                }
            });
        }

        // Drag and drop handlers
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            driveContainer.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            driveContainer.addEventListener(eventName, () => {
                dragDropOverlay.classList.add('active');
            }, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            driveContainer.addEventListener(eventName, () => {
                dragDropOverlay.classList.remove('active');
            }, false);
        });

        driveContainer.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            console.log('File dropped');
            const dt = e.dataTransfer;
            const files = dt.files;
            
            if (files.length > 0) {
                console.log('Files detected:', files.length);
                handleFiles(files);
            } else {
                console.log('No files in drop event');
            }
        }

        function handleFiles(files) {
            console.log('Handling files:', files.length);
            Array.from(files).forEach(file => {
                console.log('File:', file.name, 'Size:', file.size, 'bytes');
                if (file.size > 10 * 1024 * 1024) {
                    showProgressMessage('File terlalu besar. Maksimal 10MB.', 'error');
                    return;
                }
                uploadFile(file);
            });
        }

        async function uploadFile(file) {
            console.log('Starting upload for file:', file.name);
            
            // Show progress
            if (uploadProgress) {
                uploadProgress.classList.add('active');
            }
            if (progressFill) {
                progressFill.style.width = '0%';
            }
            if (progressInfo) {
                progressInfo.textContent = '0%';
            }
            if (progressMessage) {
                progressMessage.style.display = 'none';
            }

            // Check if we have access token
            if (!accessToken) {
                console.log('No access token, requesting authorization');
                pendingFile = file;
                // Request authorization
                if (!tokenClient) {
                    showProgressMessage('Google OAuth belum siap. Silakan tunggu beberapa detik dan coba lagi.', 'error');
                    return;
                }
                try {
                    tokenClient.requestAccessToken({ prompt: 'consent' });
                } catch (error) {
                    console.error('Error requesting access token:', error);
                    showProgressMessage('Gagal meminta akses: ' + error.message, 'error');
                }
                return;
            }

            console.log('Uploading file with access token');

            try {
                // Create FormData
                const formData = new FormData();
                formData.append('file', file);
                formData.append('folder_id', FOLDER_ID);
                formData.append('access_token', accessToken);

                // Upload using XMLHttpRequest for progress tracking
                const xhr = new XMLHttpRequest();

                xhr.upload.addEventListener('progress', (e) => {
                    if (e.lengthComputable) {
                        const percentComplete = (e.loaded / e.total) * 100;
                        progressFill.style.width = percentComplete + '%';
                        progressInfo.textContent = Math.round(percentComplete) + '%';
                    }
                });

                xhr.addEventListener('load', () => {
                    console.log('Upload response status:', xhr.status);
                    console.log('Upload response:', xhr.responseText);
                    
                    if (xhr.status === 200) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            if (response.success) {
                                if (progressFill) progressFill.style.width = '100%';
                                if (progressInfo) progressInfo.textContent = '100%';
                                showProgressMessage('File berhasil diupload: ' + file.name, 'success');
                                // Reload iframe after 2 seconds
                                setTimeout(() => {
                                    if (iframe) {
                                        iframe.src = iframe.src;
                                    }
                                }, 2000);
                            } else {
                                showProgressMessage(response.message || 'Gagal upload file', 'error');
                            }
                        } catch (e) {
                            console.error('Error parsing response:', e);
                            showProgressMessage('Gagal memproses response server', 'error');
                        }
                    } else {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            showProgressMessage(response.message || 'Gagal upload file (Status: ' + xhr.status + ')', 'error');
                        } catch (e) {
                            showProgressMessage('Gagal upload file. Status: ' + xhr.status, 'error');
                        }
                    }
                });

                xhr.addEventListener('error', (e) => {
                    console.error('Upload error:', e);
                    showProgressMessage('Terjadi kesalahan saat upload. Pastikan koneksi internet aktif.', 'error');
                });

                xhr.addEventListener('abort', () => {
                    console.log('Upload aborted');
                    showProgressMessage('Upload dibatalkan', 'error');
                });

                // Open connection first
                xhr.open('POST', UPLOAD_URL);

                // Add CSRF token after opening connection
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                if (csrfToken) {
                    xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
                }

                // Send request
                xhr.send(formData);

            } catch (error) {
                showProgressMessage('Terjadi kesalahan: ' + error.message, 'error');
            }
        }

        function showProgressMessage(message, type) {
            progressMessage.textContent = message;
            progressMessage.className = 'upload-progress-message ' + type;
            progressMessage.style.display = 'block';
        }

        // Close progress
        if (closeProgress) {
            closeProgress.addEventListener('click', () => {
                uploadProgress.classList.remove('active');
            });
        }
        @endif
    </script>
</body>
</html>

