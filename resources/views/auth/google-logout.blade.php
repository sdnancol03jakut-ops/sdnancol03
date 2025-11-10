<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Logout - Admin Guru</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .logout-container {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 40px;
            text-align: center;
            max-width: 400px;
            width: 100%;
        }

        .logout-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 40px;
        }

        .logout-container h1 {
            font-size: 24px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 12px;
        }

        .logout-container p {
            font-size: 14px;
            color: #718096;
            margin-bottom: 24px;
            line-height: 1.6;
        }

        .spinner {
            border: 3px solid #f3f4f6;
            border-top: 3px solid #667eea;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .success-message {
            color: #48bb78;
            font-size: 14px;
            margin-top: 16px;
        }
    </style>
</head>
<body>
    <div class="logout-container">
        <div class="logout-icon">✓</div>
        <h1>Logout Berhasil</h1>
        <p>Anda sedang logout dari aplikasi dan Google...</p>
        <div class="spinner"></div>
        <p class="success-message" id="statusMessage">Membersihkan data...</p>
    </div>

    <script>
        // Clear all Google OAuth related data from localStorage
        function clearGoogleData() {
            try {
                // Clear Google access token
                localStorage.removeItem('google_access_token');
                localStorage.removeItem('google_token_expiry');
                
                // Clear any other Google-related data
                const keysToRemove = [];
                for (let i = 0; i < localStorage.length; i++) {
                    const key = localStorage.key(i);
                    if (key && key.toLowerCase().includes('google')) {
                        keysToRemove.push(key);
                    }
                }
                keysToRemove.forEach(key => localStorage.removeItem(key));

                // Clear sessionStorage as well
                sessionStorage.clear();

                document.getElementById('statusMessage').textContent = 'Data berhasil dibersihkan. Mengarahkan ke halaman login...';
                
                // Redirect to login page after a short delay
                setTimeout(() => {
                    window.location.href = '{{ route("login") }}';
                }, 1500);
            } catch (error) {
                console.error('Error clearing Google data:', error);
                // Still redirect even if there's an error
                setTimeout(() => {
                    window.location.href = '{{ route("login") }}';
                }, 1500);
            }
        }

        // Execute on page load
        window.addEventListener('load', () => {
            clearGoogleData();
        });
    </script>
</body>
</html>

