# Setup untuk Testing Local (Opsional)

Jika Anda ingin test aplikasi secara lokal sebelum upload ke InfinityFree, ikuti langkah berikut:

## Opsi 1: Menggunakan XAMPP/WAMP/MAMP

1. **Install XAMPP/WAMP/MAMP**
   - Download dan install salah satu dari software tersebut

2. **Start Apache dan MySQL**
   - Jalankan Apache dan MySQL server

3. **Import Database**
   - Buka http://localhost/phpmyadmin
   - Buat database baru bernama `freefire_store`
   - Import file `database.sql`

4. **Edit Konfigurasi**
   - Buka file `config.php`
   - Ubah menjadi:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'freefire_store');
   ```

5. **Copy Files**
   - Copy semua file ke folder `htdocs` (XAMPP) atau `www` (WAMP/MAMP)

6. **Akses Website**
   - Buka http://localhost di browser
   - Admin: http://localhost/admin

## Opsi 2: Upload Langsung ke InfinityFree (Rekomendasi)

Aplikasi ini sudah siap untuk upload ke InfinityFree tanpa perlu testing lokal.

1. Login ke cPanel InfinityFree
2. Buat database MySQL
3. Import `database.sql` via phpMyAdmin
4. Upload semua file ke folder `htdocs`
5. Edit `config.php` dengan kredensial database InfinityFree
6. Akses website Anda

## Kredensial Admin Default

- **Username**: xyraofficial
- **Password**: xyra2005?

## Struktur File yang Harus di Upload

```
htdocs/
├── admin/
│   ├── index.php
│   ├── orders.php
│   ├── order_detail.php
│   ├── users.php
│   └── payment_settings.php
├── uploads/
├── .htaccess
├── config.php
├── db.php
├── index.php
├── login.php
├── register.php
├── checkout.php
├── dashboard.php
├── order_detail.php
└── logout.php
```

## Catatan Penting

- File `database.sql` tidak perlu di-upload, hanya import ke database
- Pastikan folder `uploads/` memiliki permission 755
- Jangan upload file `README.md`, `SETUP_LOCAL.md`, atau `.git` ke hosting
