# Cara Mengecek Session Login

Dokumen ini menjelaskan berbagai cara untuk mengecek apakah session login tersimpan dengan benar.

## 1. Menggunakan Halaman Debug (Paling Mudah)

Setelah login (baik dengan email/password atau Google), akses URL berikut:

```
http://localhost:8000/check-session
```

atau

```
http://your-domain.com/check-session
```

Halaman ini akan menampilkan:
- ✅ **User Session**: Data user yang sedang login (email, nama, role, login method, dll)
- ✅ **Google Session**: Data khusus untuk login Google (jika login via Google)
- ✅ **Remember Me**: Status remember me cookie
- ✅ **All Session Data**: Semua data session dalam format JSON

### Fitur Halaman Debug:
- Tampilan yang user-friendly dengan status badge
- Menampilkan semua informasi session secara detail
- Tombol untuk kembali ke halaman profil atau logout
- Menampilkan data dalam format JSON untuk debugging lanjutan

## 2. Mengecek di Controller (Untuk Developer)

Anda bisa menambahkan kode berikut di controller untuk mengecek session:

```php
// Di dalam method controller
public function someMethod(Request $request)
{
    // Cek apakah user session ada
    if ($request->session()->has('user')) {
        $user = $request->session()->get('user');
        
        // Tampilkan data user
        dd($user);
        
        // Atau cek login method
        $loginMethod = $user['login_method'] ?? 'regular';
        echo "Login method: " . $loginMethod;
    }
    
    // Cek Google session
    if ($request->session()->has('google_session')) {
        $googleSession = $request->session()->get('google_session');
        dd($googleSession);
    }
}
```

## 3. Mengecek di View/Blade

Di file blade, Anda bisa mengecek session dengan:

```blade
@if(session('user'))
    <p>User: {{ session('user')['name'] }}</p>
    <p>Email: {{ session('user')['email'] }}</p>
    <p>Login Method: {{ session('user')['login_method'] ?? 'regular' }}</p>
    
    @if(session('user')['login_method'] === 'google')
        <p>✅ Login via Google</p>
        @if(session('google_session'))
            <p>Google Session Active</p>
        @endif
    @endif
@else
    <p>❌ Tidak ada session</p>
@endif
```

## 4. Mengecek dengan Artisan Tinker

Jalankan perintah berikut di terminal:

```bash
php artisan tinker
```

Kemudian ketik:

```php
// Cek session (perlu session ID)
session()->get('user');

// Atau jika sudah ada request
$request = request();
$request->session()->get('user');
```

## 5. Mengecek di Browser (Developer Tools)

1. Buka browser Developer Tools (F12)
2. Buka tab **Application** (Chrome) atau **Storage** (Firefox)
3. Pilih **Cookies** > pilih domain Anda
4. Cari cookie dengan nama `laravel_session` atau sesuai konfigurasi session Anda
5. Copy value cookie tersebut

## 6. Test Flow Lengkap

### Test Login Regular:
1. Login dengan email/password
2. Akses `/check-session`
3. Pastikan:
   - User Session: ACTIVE
   - Login Method: `regular` (atau tidak ada)
   - Google Session: NOT FOUND

### Test Login Google:
1. Login dengan Google OAuth
2. Akses `/check-session`
3. Pastikan:
   - User Session: ACTIVE
   - Login Method: `google`
   - Google ID: ada
   - Google Session: ACTIVE
   - Login Time: terisi

### Test Logout:
1. Setelah login, akses `/check-session` (pastikan ada data)
2. Klik tombol **Logout**
3. Coba akses `/check-session` lagi
4. Pastikan semua session sudah terhapus

## 7. Mengecek Session di Middleware

Jika Anda ingin mengecek di middleware, gunakan:

```php
public function handle(Request $request, Closure $next)
{
    // Cek session
    if ($request->session()->has('user')) {
        $user = $request->session()->get('user');
        // Lakukan sesuatu dengan data user
    }
    
    return $next($request);
}
```

## Catatan Penting

⚠️ **Peringatan**: Route `/check-session` hanya untuk development/testing. 
- Di production, sebaiknya hapus atau proteksi route ini
- Atau tambahkan kondisi untuk hanya aktif di environment development:

```php
// Di routes/web.php
if (app()->environment('local')) {
    Route::get('/check-session', ...);
}
```

## Troubleshooting

### Session tidak tersimpan:
1. Cek konfigurasi session di `config/session.php`
2. Pastikan driver session sesuai (file, database, redis, dll)
3. Cek permission folder storage jika menggunakan file driver
4. Cek `.env` untuk konfigurasi session

### Session hilang setelah refresh:
1. Cek cookie settings di browser
2. Pastikan `SESSION_DOMAIN` di `.env` sesuai
3. Cek `SESSION_SECURE_COOKIE` untuk HTTPS
4. Pastikan `SESSION_SAME_SITE` sesuai kebutuhan

### Google session tidak muncul:
1. Pastikan login menggunakan Google OAuth
2. Cek apakah method `saveGoogleLoginSession()` dipanggil
3. Pastikan tidak ada error di `handleGoogleCallback()`

