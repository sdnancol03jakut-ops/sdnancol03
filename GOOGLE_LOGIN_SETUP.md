# Setup Google OAuth Login

## 1. Setup Google Cloud Console

1. Buka [Google Cloud Console](https://console.cloud.google.com/)
2. Buat project baru atau pilih project yang sudah ada
3. Aktifkan **Google+ API**:
   - Buka **APIs & Services** > **Library**
   - Cari "Google+ API" dan klik **Enable**

4. Buat OAuth 2.0 Credentials:
   - Buka **APIs & Services** > **Credentials**
   - Klik **Create Credentials** > **OAuth client ID**
   - Pilih **Web application**
   - Isi:
     - **Name**: Admin Guru App (atau nama lain)
     - **Authorized JavaScript origins**: 
       ```
       http://localhost
       http://localhost:8000
       http://127.0.0.1
       http://127.0.0.1:8000
       ```
     - **Authorized redirect URIs**:
       ```
       http://localhost/auth/google/callback
       http://localhost:8000/auth/google/callback
       http://127.0.0.1/auth/google/callback
       http://127.0.0.1:8000/auth/google/callback
       ```
   - Klik **Create**
   - Copy **Client ID** dan **Client Secret**

## 2. Setup Environment Variables

Tambahkan ke file `.env`:

```env
GOOGLE_CLIENT_ID=your-client-id-here
GOOGLE_CLIENT_SECRET=your-client-secret-here
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

**Catatan**: Ganti `http://localhost:8000` dengan URL aplikasi Anda jika berbeda.

## 3. Install Dependencies

Laravel Socialite sudah terinstall. Jika belum, jalankan:

```bash
composer require laravel/socialite
```

## 4. Cara Kerja

### Login dengan Google:
1. User klik tombol "Masuk dengan Google" di halaman login
2. User diarahkan ke Google untuk autentikasi
3. Setelah berhasil, Google mengembalikan data user
4. Sistem mengecek apakah email user ada di `config/guru.php`:
   - **Jika ada**: Menggunakan nama dan role dari config
   - **Jika tidak ada**: Membuat user baru dengan role `guru` dan nama dari Google
5. Data user disimpan di session
6. User diarahkan ke halaman sesuai role:
   - **Admin**: `/` (profil)
   - **Guru**: `/guru/{nama-guru}` (guru-name)

### Data yang Disimpan di Session:
- `email`: Email dari Google
- `name`: Nama (dari config jika ada, atau dari Google)
- `role`: Role user (admin/guru)
- `avatar`: URL avatar dari Google
- `google_id`: Google ID user
- `login_method`: 'google'

## 5. Testing

1. Buka halaman login: `http://localhost:8000/login`
2. Klik tombol "Masuk dengan Google"
3. Pilih akun Google
4. Setelah berhasil, akan diarahkan ke halaman dashboard

## 6. Troubleshooting

### Error: redirect_uri_mismatch
**Solusi**: Pastikan redirect URI di Google Cloud Console sama dengan yang di `.env`

### Error: invalid_client
**Solusi**: Pastikan `GOOGLE_CLIENT_ID` dan `GOOGLE_CLIENT_SECRET` di `.env` sudah benar

### Error: access_denied
**Solusi**: User membatalkan proses login. Coba lagi.

### Socialite tidak ditemukan
**Solusi**: Jalankan `composer require laravel/socialite` dan `composer dump-autoload`

## 7. Catatan Penting

- Pastikan redirect URI di Google Cloud Console sesuai dengan URL aplikasi Anda
- Untuk production, gunakan HTTPS
- Data login disimpan di session, bukan database
- User yang login dengan Google akan otomatis memiliki role `guru` jika email tidak ada di config

