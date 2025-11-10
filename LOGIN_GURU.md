# Login Guru - Dokumentasi

## Cara Kerja Login

Sistem login menggunakan file konfigurasi lokal (`config/guru.php`) tanpa menggunakan database.

## Menambah User Baru

1. Buka file `config/guru.php`
2. Tambahkan data user baru di array `users`:

```php
'users' => [
    [
        'email' => 'email@example.com',
        'password' => '$2y$10$...', // Hash password menggunakan bcrypt
        'name' => 'Nama User',
    ],
],
```

## Membuat Hash Password

Untuk membuat hash password baru, jalankan perintah berikut di terminal:

```bash
php artisan tinker
```

Kemudian ketik:
```php
Hash::make('password_anda')
```

Copy hasil hash dan paste ke file `config/guru.php`.

## Default Login

- **Email**: `admin@sdancol03.sch.id`
- **Password**: `password`

- **Email**: `guru@sdancol03.sch.id`
- **Password**: `password`

## Catatan

- Password disimpan dalam bentuk hash menggunakan bcrypt
- Data login disimpan di file `config/guru.php`
- Tidak menggunakan database untuk autentikasi
- Session digunakan untuk menyimpan status login

