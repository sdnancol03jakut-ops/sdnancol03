# Setup Google OAuth untuk Localhost dengan IP Address

## Masalah
Jika Anda menggunakan Laravel di localhost dengan IP address (contoh: `http://192.168.100.135:8000`), Google OAuth mungkin tidak bekerja karena redirect URI tidak dikonfigurasi dengan benar.

## Solusi

### 1. Buka Google Cloud Console
- Kunjungi: https://console.cloud.google.com/
- Pilih project Anda
- Buka **APIs & Services** > **Credentials**
- Klik pada **OAuth 2.0 Client ID** yang Anda gunakan

### 2. Update Authorized JavaScript Origins
Tambahkan semua variasi URL yang mungkin digunakan:

```
http://localhost
http://localhost:8000
http://127.0.0.1
http://127.0.0.1:8000
http://192.168.100.135
http://192.168.100.135:8000
```

**PENTING**: 
- Jangan gunakan trailing slash (`/`)
- Tambahkan semua variasi IP dan localhost
- Jika menggunakan port lain, tambahkan juga

### 3. Update Authorized Redirect URIs
Tambahkan URL yang sama dengan Authorized JavaScript Origins:

```
http://localhost
http://localhost:8000
http://127.0.0.1
http://127.0.0.1:8000
http://192.168.100.135
http://192.168.100.135:8000
```

### 4. Simpan Perubahan
- Klik **Save**
- Tunggu beberapa detik (biasanya 1-2 menit) untuk perubahan diterapkan

### 5. Test Kembali
1. **Clear cache browser** atau gunakan **Incognito/Private mode**
2. Buka aplikasi dengan IP address: `http://192.168.100.135:8000`
3. Coba drag and drop file
4. Buka **Developer Console** (F12) untuk melihat log dan error

## Debugging

### Cek Browser Console
Buka Developer Tools (F12) dan lihat tab Console untuk melihat:
- Apakah Google Sign-In script ter-load?
- Apakah ada error OAuth?
- Apakah file terdeteksi saat drag and drop?

### Cek Network Tab
Lihat tab Network untuk melihat:
- Apakah request ke Google OAuth berhasil?
- Apakah request upload ke server berhasil?
- Status code dan response dari server

### Common Errors

#### Error: redirect_uri_mismatch
**Penyebab**: Redirect URI tidak sesuai dengan yang dikonfigurasi di Google Cloud Console

**Solusi**: 
- Pastikan URL di address bar browser sama persis dengan yang dikonfigurasi
- Tambahkan semua variasi URL (localhost, IP, dengan/tanpa port)

#### Error: Script tidak ter-load
**Penyebab**: Koneksi internet atau firewall memblokir Google Sign-In script

**Solusi**:
- Pastikan koneksi internet aktif
- Cek firewall/antivirus tidak memblokir
- Coba akses langsung: https://accounts.google.com/gsi/client

#### Error: CSRF token mismatch
**Penyebab**: CSRF token tidak valid

**Solusi**:
- Pastikan meta tag CSRF token ada di head
- Pastikan X-CSRF-TOKEN header dikirim dengan request

## Tips

1. **Gunakan IP yang konsisten**: Jika menggunakan IP address, pastikan IP tidak berubah
2. **Test di Incognito mode**: Untuk menghindari cache browser
3. **Cek log server**: Lihat `storage/logs/laravel.log` untuk error dari server
4. **Pastikan folder Google Drive sudah di-sharing**: Folder harus di-sharing dengan permission "Editor" agar bisa upload

## Verifikasi Setup

Setelah mengkonfigurasi, verifikasi dengan:
1. Buka aplikasi di browser
2. Buka Developer Console (F12)
3. Coba drag and drop file
4. Lihat console log - seharusnya ada log:
   - "Drive Upload Initialized"
   - "File dropped"
   - "Files detected"
   - "Starting upload for file"
   - "Upload response status: 200"

Jika semua log muncul tanpa error, setup sudah benar!

