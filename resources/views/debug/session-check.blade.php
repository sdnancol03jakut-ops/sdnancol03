<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Session - Debug</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .header p {
            opacity: 0.9;
            font-size: 14px;
        }

        .content {
            padding: 30px;
        }

        .session-section {
            margin-bottom: 30px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
        }

        .section-header {
            background: #f5f5f5;
            padding: 15px 20px;
            border-bottom: 1px solid #e0e0e0;
            font-weight: 600;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-header::before {
            content: "📋";
            font-size: 20px;
        }

        .section-content {
            padding: 20px;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 10px;
        }

        .status-active {
            background: #d4edda;
            color: #155724;
        }

        .status-inactive {
            background: #f8d7da;
            color: #721c24;
        }

        .data-item {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f0f0f0;
        }

        .data-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .data-label {
            font-weight: 600;
            color: #666;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        .data-value {
            color: #333;
            font-size: 15px;
            word-break: break-word;
            padding: 10px;
            background: #f9f9f9;
            border-radius: 4px;
            border-left: 3px solid #667eea;
        }

        .data-value-null {
            color: #999;
            font-style: italic;
        }

        .json-view {
            background: #2d2d2d;
            color: #f8f8f2;
            padding: 15px;
            border-radius: 6px;
            overflow-x: auto;
            font-family: 'Courier New', monospace;
            font-size: 13px;
            line-height: 1.6;
        }

        .actions {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #e0e0e0;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        .info-box {
            background: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .info-box p {
            color: #1976D2;
            font-size: 14px;
            line-height: 1.6;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }

        .empty-state::before {
            content: "⚠️";
            font-size: 48px;
            display: block;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔍 Session Checker</h1>
            <p>Informasi lengkap tentang session login Anda</p>
        </div>

        <div class="content">
            <div class="info-box">
                <p><strong>Catatan:</strong> Halaman ini hanya untuk debugging. Pastikan untuk menghapus atau memproteksi route ini di production.</p>
            </div>

            <!-- User Session -->
            <div class="session-section">
                <div class="section-header">
                    User Session
                    @if($userSession)
                        <span class="status-badge status-active">ACTIVE</span>
                    @else
                        <span class="status-badge status-inactive">NOT FOUND</span>
                    @endif
                </div>
                <div class="section-content">
                    @if($userSession)
                        <div class="data-item">
                            <div class="data-label">Email</div>
                            <div class="data-value">{{ $userSession['email'] ?? 'N/A' }}</div>
                        </div>
                        <div class="data-item">
                            <div class="data-label">Nama</div>
                            <div class="data-value">{{ $userSession['name'] ?? 'N/A' }}</div>
                        </div>
                        <div class="data-item">
                            <div class="data-label">Role</div>
                            <div class="data-value">{{ $userSession['role'] ?? 'N/A' }}</div>
                        </div>
                        <div class="data-item">
                            <div class="data-label">Login Method</div>
                            <div class="data-value">{{ $userSession['login_method'] ?? 'regular' }}</div>
                        </div>
                        @if(isset($userSession['google_id']))
                        <div class="data-item">
                            <div class="data-label">Google ID</div>
                            <div class="data-value">{{ $userSession['google_id'] }}</div>
                        </div>
                        @endif
                        @if(isset($userSession['avatar']))
                        <div class="data-item">
                            <div class="data-label">Avatar URL</div>
                            <div class="data-value">{{ $userSession['avatar'] }}</div>
                        </div>
                        @endif
                        @if(isset($userSession['login_time']))
                        <div class="data-item">
                            <div class="data-label">Login Time</div>
                            <div class="data-value">{{ $userSession['login_time'] }}</div>
                        </div>
                        @endif
                    @else
                        <div class="empty-state">
                            <p>User session tidak ditemukan</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Google Session -->
            <div class="session-section">
                <div class="section-header">
                    Google Session
                    @if($googleSession)
                        <span class="status-badge status-active">ACTIVE</span>
                    @else
                        <span class="status-badge status-inactive">NOT FOUND</span>
                    @endif
                </div>
                <div class="section-content">
                    @if($googleSession)
                        <div class="data-item">
                            <div class="data-label">Authenticated</div>
                            <div class="data-value">{{ $googleSession['authenticated'] ? 'Yes' : 'No' }}</div>
                        </div>
                        <div class="data-item">
                            <div class="data-label">Login Time</div>
                            <div class="data-value">{{ $googleSession['login_time'] ?? 'N/A' }}</div>
                        </div>
                        <div class="data-item">
                            <div class="data-label">Last Activity</div>
                            <div class="data-value">{{ $googleSession['last_activity'] ?? 'N/A' }}</div>
                        </div>
                    @else
                        <div class="empty-state">
                            <p>Google session tidak ditemukan (mungkin login dengan metode regular)</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Remember Me -->
            <div class="session-section">
                <div class="section-header">
                    Remember Me
                    @if($rememberMe)
                        <span class="status-badge status-active">ENABLED</span>
                    @else
                        <span class="status-badge status-inactive">DISABLED</span>
                    @endif
                </div>
                <div class="section-content">
                    <div class="data-value {{ $rememberMe ? '' : 'data-value-null' }}">
                        {{ $rememberMe ? 'Remember me aktif' : 'Remember me tidak aktif' }}
                    </div>
                </div>
            </div>

            <!-- All Session Data (JSON) -->
            <div class="session-section">
                <div class="section-header">
                    All Session Data (JSON)
                </div>
                <div class="section-content">
                    <pre class="json-view">{{ json_encode($allSession, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                </div>
            </div>

            <!-- Actions -->
            <div class="actions">
                <a href="{{ route('profil') }}" class="btn btn-primary">Kembali ke Profil</a>
                <a href="{{ route('guru.name', ['name' => strtolower(str_replace(' ', '-', $userSession['name'] ?? 'guru'))]) }}" class="btn btn-secondary">Ke Halaman Guru</a>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger">Logout</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

