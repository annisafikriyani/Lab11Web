# Lab11Web Melanjutkan Praktikum 10 
## Aplikasi Modular PHP (Lab 10 - PHP OOP)
Aplikasi PHP modular dengan OOP, routing lewat `.htaccess`, autentikasi (registrasi, login, logout), dan CRUD artikel.

### Nama : Annisa Fikriyani
### NIM   : 312510314
------

## Struktur Folder

```
lab10_php_oop/
├── index.php          # front controller + router (whitelist route)
├── config.php         # konfigurasi database & base_url
├── .htaccess          # rewrite semua request ke index.php
├── assets/style.css
├── class/             # Database.php, Form.php, Auth.php
├── module/
│   ├── auth/          # login, register, logout
│   ├── artikel/       # index, tambah, ubah, hapus
│   ├── dashboard/
│   └── admin/         # route khusus role admin
└── template/          # header, sidebar, footer
```

<img width="1148" height="1016" alt="image" src="https://github.com/user-attachments/assets/9690de5a-09a9-4415-94b5-6d61b3039a5e" />

## Cara Menjalankan

1. Salin folder project ke `C:\xampp\htdocs\lab10_php_oop`.
2. Jalankan **Apache** dan **MySQL** di XAMPP.
3. Buat database `latihan_oop` di phpMyAdmin, lalu buat tabel `users` (`id`, `nama`, `email`, `password_hash`, `role`) dan `artikel`.
4. Sesuaikan `config.php` bila perlu (host, username, password, `base_url`).
5. Buka `http://localhost/lab10_php_oop/`.

> Kolom `password_hash` harus bertipe `VARCHAR(255)`. Password **tidak** disimpan apa adanya, melainkan hasil `password_hash()` (bcrypt, sekitar 60 karakter, diawali `$2y$`).
---

### 1. Akses `/auth/register`

**Langkah:** buka `http://localhost/lab10_php_oop/auth/register`.

**Hasil:** form registrasi tampil.

<img width="1917" height="1036" alt="image" src="https://github.com/user-attachments/assets/a3a59bc6-af5d-469f-9f01-921f8c0020df" />

### 2. Registrasi data kosong / email tidak valid

**Langkah:** isi nama dengan spasi saja, atau email `a@b` (lolos validasi browser, tapi ditolak `filter_var` di server), password valid, lalu klik **Daftar**.

**Hasil:** 
Data kosong
<img width="1917" height="966" alt="image" src="https://github.com/user-attachments/assets/a170950a-310d-47b6-8dec-a4569392ede8" />

email tidak sesuai 
<img width="1917" height="1033" alt="image" src="https://github.com/user-attachments/assets/b8c3f98b-9c3e-4412-8875-c9f52f1ebd93" />


### 3. Password kurang dari 8 karakter

**Langkah:** isi data valid dengan password 5 karakter (misalnya `abc12`). Bila browser menahan lewat atribut `minlength`, tekan F12, hapus atribut `minlength` pada input password, lalu kirim lagi.

**Hasil:** "Password minimal 8 karakter."

<img width="1917" height="982" alt="image" src="https://github.com/user-attachments/assets/1676748e-22ea-4652-a8b5-9644b109730f" />


### 4. Email sudah digunakan

**Langkah:** daftar dengan email yang sudah ada di tabel `users`.

**Hasil:** "Email sudah terdaftar."

<img width="1917" height="967" alt="image" src="https://github.com/user-attachments/assets/f025d7e7-1aa6-45cc-b098-461629440e2d" />


### 5. Registrasi valid

**Langkah:** isi nama, email baru, password minimal 8 karakter, dan konfirmasi yang sama. Setelah sukses, buka tabel `users` di phpMyAdmin.

**Hasil:** muncul "Registrasi berhasil. Silakan login." dan kolom `password_hash` berisi hash bcrypt (`$2y$10$...`), bukan password asli.

ketika sudah valid
<img width="1916" height="917" alt="Screenshot 2026-12-08 215636" src="https://github.com/user-attachments/assets/15c47a61-da0c-462f-9c8a-6ca5afb480df" />

akan muncul di database
<img width="1917" height="727" alt="image" src="https://github.com/user-attachments/assets/4c1698fb-e69d-4db3-93ed-e9200b8dbe1c" />

### 6. Login password salah

**Langkah:** buka `http://localhost/lab10_php_oop/auth/login`, isi email yang benar dengan password yang salah.

**Hasil:** "Email atau password tidak sesuai." (pesan umum, tidak membocorkan mana yang salah).

<img width="1917" height="970" alt="Screenshot 2026-12-08 215926" src="https://github.com/user-attachments/assets/84aa9085-3a1e-4155-9af9-96ed46be1dde" />

### 7. Login benar

**Langkah:** login dengan email dan password yang benar.
**Hasil:** session dibuat, user masuk ke aplikasi. Dashboard bisa dibuka lewat menu 
log in berhasil 
<img width="1917" height="977" alt="image" src="https://github.com/user-attachments/assets/9221eeac-c087-4185-a88f-f2b707ec10dc" />

### 8. Akses dashboard tanpa login

**Langkah:** dalam keadaan belum login (atau di jendela Incognito), ketik `http://localhost/lab10_php_oop/dashboard/index`.

**Hasil:** dialihkan ke `/auth/login`.


### 9. Refresh dashboard

**Langkah:** login, buka dashboard, lalu tekan **F5**.

**Hasil:** halaman tetap tampil dan status login tetap aktif.

<img width="1917" height="970" alt="image" src="https://github.com/user-attachments/assets/2929a495-b042-4d8a-b5d1-92b1f730b4e6" />

### 10. Logout lalu akses dashboard

**Langkah:** klik **Logout**, lalu ketik `http://localhost/lab10_php_oop/dashboard/index`.

**Hasil:** session sudah berakhir, akses ditolak dan dialihkan ke halaman login.

### 11. Akses route tak terdaftar

**Langkah:** buka `http://localhost/lab10_php_oop/abc/xyz`. Tekan F12, tab **Network**, lalu F5 untuk melihat status.

**Hasil:** tampil "404 - Modul atau halaman tidak ditemukan" dengan status **404**.

<img width="1917" height="968" alt="Screenshot 2026-12-08 221009" src="https://github.com/user-attachments/assets/e354a39e-113e-4289-9fb3-7bbfcd0722a0" />


## Catatan Keamanan

- Password disimpan dengan `password_hash()` dan diperiksa dengan `password_verify()`.
- Query memakai prepared statement (`mysqli`).
- Output di-escape dengan `htmlspecialchars()`.
- Router memakai whitelist route; halaman terproteksi memanggil `Auth::requireLogin()`, dan halaman admin memanggil `Auth::requireRole("admin")`.
