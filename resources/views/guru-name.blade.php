<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Halaman Guru - {{ $guruName }}</title>
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    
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
            color: #1f2933;
            min-height: 100vh;
            padding: 40px 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated background elements */
        body::before {
            content: '';
            position: fixed;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -250px;
            right: -250px;
            animation: float 20s ease-in-out infinite;
            z-index: 0;
        }

        body::after {
            content: '';
            position: fixed;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            bottom: -200px;
            left: -200px;
            animation: float 15s ease-in-out infinite reverse;
            z-index: 0;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(120deg); }
            66% { transform: translate(-20px, 20px) rotate(240deg); }
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .header {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px;
            margin-bottom: 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .profile-picture {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 5px solid rgba(102, 126, 234, 0.2);
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 42px;
            font-weight: 700;
            letter-spacing: 1px;
            box-shadow: 0 8px 24px rgba(102, 126, 234, 0.4);
            transition: transform 0.3s ease;
            overflow: hidden;
            position: relative;
            object-fit: cover;
        }

        .profile-picture img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .profile-picture .initials {
            position: absolute;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .profile-picture:hover {
            transform: scale(1.05) rotate(5deg);
        }

        .header-info h1 {
            font-size: 32px;
            font-weight: 800;
            color: #2d3748;
            margin-bottom: 8px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header-info p {
            font-size: 15px;
            color: #718096;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .header-info p::before {
            content: '✉';
            font-size: 16px;
        }

        .header-actions {
            display: flex;
            gap: 12px;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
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

        .btn:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            box-shadow: 0 4px 16px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(102, 126, 234, 0.5);
        }

        .btn-secondary {
            background: rgba(226, 232, 240, 0.9);
            color: #4a5568;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-secondary:hover {
            background: rgba(203, 213, 224, 0.9);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .content {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px;
            position: relative;
            overflow: hidden;
        }

        .content::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        }

        .content h2 {
            font-size: 28px;
            font-weight: 800;
            color: #2d3748;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .content h2::before {
            content: '';
            width: 4px;
            height: 28px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .info-card {
            padding: 24px;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
            border-radius: 16px;
            border-left: 4px solid #667eea;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .info-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: radial-gradient(circle, rgba(102, 126, 234, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            transform: translate(30%, -30%);
        }

        .info-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(102, 126, 234, 0.2);
            border-left-width: 6px;
        }

        .info-card label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #667eea;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }

        .info-card .value {
            font-size: 20px;
            font-weight: 700;
            color: #2d3748;
        }

        .welcome-message {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            border-radius: 16px;
            padding: 32px;
            margin-bottom: 32px;
            border-left: 4px solid #667eea;
            position: relative;
            overflow: hidden;
        }

        .welcome-message::before {
            content: '✨';
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 48px;
            opacity: 0.1;
        }

        .welcome-message h3 {
            font-size: 24px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 12px;
        }

        .welcome-message p {
            font-size: 15px;
            color: #4a5568;
            line-height: 1.7;
        }

        @media (max-width: 768px) {
            body {
                padding: 20px 10px;
            }

            .header {
                flex-direction: column;
                text-align: center;
                padding: 32px 24px;
            }

            .header-left {
                flex-direction: column;
            }

            .profile-picture {
                width: 100px;
                height: 100px;
                font-size: 36px;
            }

            .profile-picture .initials {
                font-size: 36px;
            }

            .header-info h1 {
                font-size: 24px;
            }

            .header-actions {
                width: 100%;
                justify-content: center;
            }

            .btn {
                flex: 1;
            }

            .content {
                padding: 24px;
            }

            .content h2 {
                font-size: 22px;
            }
        }

        form {
            display: inline;
        }

        .menu-section {
            margin-top: 32px;
        }

        .menu-section-title {
            font-size: 20px;
            font-weight: 700;
            color: #718096;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .menu-section-title::after {
            content: '';
            flex: 1;
            height: 2px;
            background: linear-gradient(90deg, #e5e7eb 0%, transparent 100%);
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            align-items: stretch;
        }

        .menu-item {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(248, 250, 252, 0.9) 100%);
            border: 2px solid rgba(102, 126, 234, 0.2);
            border-radius: 16px;
            padding: 24px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            color: #2d3748;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .menu-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: left 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 0;
        }

        .menu-item::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
            z-index: 1;
        }

        .menu-item:hover::before {
            left: 0;
        }

        .menu-item:hover::after {
            width: 200px;
            height: 200px;
        }

        .menu-item:hover {
            border-color: #667eea;
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 12px 32px rgba(102, 126, 234, 0.4);
        }

        .menu-item-text {
            font-size: 15px;
            font-weight: 700;
            line-height: 1.5;
            word-wrap: break-word;
            position: relative;
            z-index: 2;
            transition: color 0.3s ease;
        }

        .menu-item:hover .menu-item-text {
            color: white;
        }

        @media (max-width: 1024px) {
            .menu-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 16px;
            }
        }

        @media (max-width: 768px) {
            .menu-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 16px;
            }

            .menu-item {
                padding: 20px 16px;
                min-height: 90px;
            }

            .menu-item-text {
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            .menu-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .menu-item {
                min-height: 80px;
                padding: 16px 12px;
            }

            .menu-item-text {
                font-size: 13px;
            }
        }

    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-left">
                <div class="profile-picture">
                    @php
                        $initials = strtoupper(substr($guruName, 0, 2));
                        if (strlen($guruName) > 2) {
                            $words = explode(' ', $guruName);
                            if (count($words) >= 2) {
                                $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
                            }
                        }
                    @endphp
                    @if(isset($guruAvatar) && !empty($guruAvatar))
                        <img src="{{ $guruAvatar }}" alt="{{ $guruName }}" loading="lazy" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="initials" style="display: none;">{{ $initials }}</div>
                    @else
                        <div class="initials">{{ $initials }}</div>
                    @endif
                </div>
                <div class="header-info">
                    <h1>{{ $guruName }}</h1>
                    <p>{{ $guruEmail }}</p>
                </div>
            </div>
            <div class="header-actions">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-secondary">Logout</button>
                </form>
            </div>
        </div>

        <div class="content">
            <div class="welcome-message">
                <h3>Selamat Datang, {{ $guruName }}!</h3>
                <p>Ini adalah halaman dashboard Anda. Di sini Anda dapat mengelola informasi dan dokumen Anda.</p>
            </div>

            <h2>Informasi Profil</h2>
            <div class="info-grid">
                <div class="info-card">
                    <label>Nama Lengkap</label>
                    <div class="value">{{ $guruName }}</div>
                </div>
                <div class="info-card">
                    <label>Email</label>
                    <div class="value">{{ $guruEmail }}</div>
                </div>
                <div class="info-card">
                    <label>Role</label>
                    <div class="value">Guru</div>
                </div>
            </div>

            <h2>Menu Guru</h2>
            <div class="menu-section">
                <div class="menu-section-title">Pilih Menu</div>
                <div class="menu-grid">
                    <a href="#" class="menu-item" data-menu="DAFTAR HADIR">
                        <div class="menu-item-text">DAFTAR HADIR</div>
                    </a>
                    <a href="#" class="menu-item" data-menu="KKTP">
                        <div class="menu-item-text">KKTP</div>
                    </a>
                    <a href="#" class="menu-item" data-menu="JURNAL">
                        <div class="menu-item-text">JURNAL</div>
                    </a>
                    <a href="#" class="menu-item" data-menu="MODUL PEMBELAJARAN">
                        <div class="menu-item-text">MODUL PEMBELAJARAN</div>
                    </a>
                    <a href="#" class="menu-item" data-menu="ARSIP SOAL">
                        <div class="menu-item-text">ARSIP SOAL</div>
                    </a>
                    <a href="#" class="menu-item" data-menu="DAFTAR NILAI">
                        <div class="menu-item-text">DAFTAR NILAI</div>
                    </a>
                    <a href="#" class="menu-item" data-menu="BAHAN AJAR">
                        <div class="menu-item-text">BAHAN AJAR</div>
                    </a>
                    <a href="#" class="menu-item" data-menu="LAYANAN BK">
                        <div class="menu-item-text">LAYANAN BK</div>
                    </a>
                    <a href="#" class="menu-item" data-menu="PROTA - PROMES">
                        <div class="menu-item-text">PROTA - PROMES</div>
                    </a>
                    <a href="#" class="menu-item" data-menu="CAPAIAN & TUJUAN PEMBELAJARAN">
                        <div class="menu-item-text">CAPAIAN & TUJUAN PEMBELAJARAN</div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Google Drive API Configuration
        const GET_MENU_FOLDER_URL = '{{ route("drive.get-menu-folder") }}';
        const LOGIN_METHOD = '{{ $loginMethod ?? "regular" }}';
        const GOOGLE_ACCESS_TOKEN = @json($googleAccessToken ?? null);

        // Handle menu item clicks
        document.querySelectorAll('.menu-item').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                const menuName = this.getAttribute('data-menu');
                
                if (!menuName) {
                    console.error('Menu name not found');
                    return;
                }

                // Check if user logged in with Google
                if (LOGIN_METHOD !== 'google' || !GOOGLE_ACCESS_TOKEN) {
                    alert('Anda harus login dengan Google untuk mengakses folder ini.');
                    return;
                }

                // Show loading
                const originalText = this.querySelector('.menu-item-text').textContent;
                this.querySelector('.menu-item-text').textContent = 'Memuat...';
                this.style.pointerEvents = 'none';

                // Get folder ID for this menu
                fetch(GET_MENU_FOLDER_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        menu_name: menuName
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Get back URL to return to guru page
                        const backUrl = '{{ route("guru.name", ["name" => strtolower(str_replace(" ", "-", $guruName))]) }}';
                        // Redirect to drive view page with folder ID and back URL
                        window.location.href = '{{ route("drive") }}?menu=' + encodeURIComponent(menuName) + '&folder_id=' + encodeURIComponent(data.folder_id) + '&guru=' + encodeURIComponent('{{ $guruName }}') + '&back=' + encodeURIComponent(backUrl);
                    } else {
                        alert('Gagal membuka folder: ' + (data.message || 'Folder tidak ditemukan'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat membuka folder.');
                })
                .finally(() => {
                    // Restore original text
                    this.querySelector('.menu-item-text').textContent = originalText;
                    this.style.pointerEvents = 'auto';
                });
            });
        });
    </script>
</body>
</html>

