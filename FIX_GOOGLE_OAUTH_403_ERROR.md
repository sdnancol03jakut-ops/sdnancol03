# Cara Mengatasi Error 403: access_denied Google OAuth

## Masalah
Anda mendapatkan error:
```
Akses diblokir: SDNANCOL03 belum menyelesaikan proses verifikasi Google
Error 403: access_denied
```

Ini terjadi karena aplikasi Google OAuth masih dalam **mode testing** dan email Anda belum ditambahkan sebagai **test user**.

## Solusi 1: Menambahkan Test User (Cara Cepat)

### Langkah-langkah:

1. **Buka Google Cloud Console**
   - Kunjungi: https://console.cloud.google.com/
   - Pilih project Anda (SDNANCOL03)

2. **Buka OAuth Consent Screen**
   - Klik menu **APIs & Services** > **OAuth consent screen**
   - Atau langsung: https://console.cloud.google.com/apis/credentials/consent

3. **Tambahkan Test Users**
   - Scroll ke bawah ke bagian **Test users**
   - Klik tombol **+ ADD USERS**
   - Tambahkan email yang akan digunakan untuk login:
     - `susahja001@gmail.com` (email Anda)
     - Email lain yang akan digunakan untuk testing
   - Klik **ADD**

4. **Simpan Perubahan**
   - Pastikan semua perubahan sudah disimpan

5. **Coba Login Lagi**
   - Tunggu beberapa menit agar perubahan diterapkan
   - Coba login dengan Google lagi

## Solusi 2: Memverifikasi Aplikasi (Untuk Production)

Jika aplikasi akan digunakan oleh banyak user, Anda perlu memverifikasi aplikasi:

### Langkah-langkah:

1. **Siapkan Informasi Aplikasi**
   - Nama aplikasi
   - Logo aplikasi (opsional)
   - Support email
   - Privacy policy URL
   - Terms of service URL

2. **Buka OAuth Consent Screen**
   - Klik menu **APIs & Services** > **OAuth consent screen**

3. **Isi Informasi Aplikasi**
   - **App name**: Nama aplikasi Anda
   - **User support email**: Email untuk support
   - **Developer contact information**: Email developer
   - **App logo**: Upload logo (opsional)
   - **Application home page**: URL aplikasi
   - **Privacy policy link**: URL privacy policy
   - **Terms of service link**: URL terms of service
   - **Authorized domains**: Domain aplikasi Anda

4. **Tambahkan Scopes**
   - Pastikan scope berikut sudah ditambahkan:
     - `openid`
     - `profile`
     - `email`
     - `https://www.googleapis.com/auth/drive.file`

5. **Submit untuk Verifikasi**
   - Klik **SAVE AND CONTINUE**
   - Ikuti proses verifikasi Google
   - Proses verifikasi bisa memakan waktu beberapa hari

## Solusi 3: Menggunakan OAuth Consent Screen yang Sudah Ada

Jika Anda sudah memiliki OAuth consent screen yang sudah diverifikasi:

1. **Cek OAuth Consent Screen**
   - Pastikan aplikasi menggunakan OAuth consent screen yang benar
   - Pastikan project ID sudah sesuai

2. **Cek Client ID**
   - Pastikan `GOOGLE_CLIENT_ID` di `.env` sesuai dengan Client ID di Google Cloud Console
   - Pastikan Client ID adalah untuk **Web application**, bukan untuk jenis lain

## Solusi 4: Menggunakan Internal User Type (Hanya untuk G Suite/Workspace)

Jika Anda menggunakan Google Workspace (G Suite):

1. **Ubah User Type ke Internal**
   - Buka **OAuth consent screen**
   - Ubah **User Type** dari **External** ke **Internal**
   - Ini hanya tersedia untuk Google Workspace

## Checklist Troubleshooting

- [ ] Email sudah ditambahkan sebagai test user
- [ ] OAuth consent screen sudah dikonfigurasi dengan benar
- [ ] Client ID dan Client Secret sudah benar di `.env`
- [ ] Redirect URI sudah dikonfigurasi dengan benar
- [ ] Scope sudah ditambahkan dengan benar
- [ ] Sudah menunggu beberapa menit setelah perubahan

## Catatan Penting

1. **Mode Testing**: 
   - Aplikasi dalam mode testing hanya bisa diakses oleh test user
   - Maksimal 100 test user
   - Token akan expired setelah 7 hari

2. **Mode Production**:
   - Aplikasi bisa diakses oleh semua user
   - Perlu verifikasi dari Google
   - Token tidak akan expired (selama refresh token masih valid)

3. **Waktu Tunggu**:
   - Setelah menambahkan test user, tunggu 5-10 menit
   - Clear cache browser jika masih error
   - Coba di browser incognito/private mode

## Link Penting

- Google Cloud Console: https://console.cloud.google.com/
- OAuth Consent Screen: https://console.cloud.google.com/apis/credentials/consent
- OAuth 2.0 Playground: https://developers.google.com/oauthplayground/

## Jika Masih Error

1. **Cek Console Browser**
   - Buka Developer Tools (F12)
   - Cek tab Console untuk error detail
   - Cek tab Network untuk request yang gagal

2. **Cek Log Laravel**
   - Cek file `storage/logs/laravel.log`
   - Cari error terkait Google OAuth

3. **Test dengan OAuth 2.0 Playground**
   - Gunakan OAuth 2.0 Playground untuk test
   - Pastikan scope dan credentials sudah benar

4. **Hubungi Developer**
   - Jika masih error, hubungi developer aplikasi
   - Berikan detail error dan screenshot

