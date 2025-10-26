# 📘 Panduan Setup di InfinityFree

## Langkah 1: Buat Database

1. Login ke **cPanel InfinityFree**
2. Cari menu **MySQL Databases**
3. Klik **Create Database**
4. Database akan otomatis dibuat dengan nama seperti: `if0_40225547_namadatabase`
5. **Catat informasi berikut:**
   - Database Name: `if0_40225547_namadatabase` (contoh)
   - Database Host: `sql123.infinityfree.com` (contoh)
   - Username: `if0_40225547` (contoh)
   - Password: (yang Anda buat)

## Langkah 2: Import Database

1. Di cPanel, buka **phpMyAdmin**
2. Pilih database yang baru dibuat
3. Klik tab **Import**
4. Pilih file `database.sql`
5. Klik **Go** untuk import
6. ✅ Database sekarang sudah berisi tabel dan data

**💡 Catatan:** File SQL sudah menggunakan `INSERT IGNORE` sehingga aman di-import berulang kali tanpa error duplicate entry.

## Langkah 3: Upload Files

1. Buka **File Manager** di cPanel
2. Masuk ke folder `htdocs`
3. **Hapus semua file default** (index.html, default.html, dll)
4. Upload semua file aplikasi:
   - Semua file PHP (index.php, login.php, dll)
   - Folder `admin/`
   - Folder `uploads/` (pastikan kosong)
   - File `.htaccess`

## Langkah 4: Edit config.php

1. Di File Manager, buka file `config.php`
2. Klik kanan → **Edit** atau **Code Editor**
3. Update baris berikut dengan info database Anda:

```php
// Database configuration
define('DB_HOST', 'sql123.infinityfree.com');     // Ganti dengan host Anda
define('DB_USER', 'if0_40225547');                 // Ganti dengan username Anda
define('DB_PASS', 'password_database_anda');       // Ganti dengan password Anda
define('DB_NAME', 'if0_40225547_freefire');       // Ganti dengan nama database Anda
```

4. **Save Changes**

## Langkah 5: Set Permission Folder

1. Di File Manager, klik kanan folder `uploads`
2. Pilih **Change Permissions**
3. Set menjadi **755**
4. Centang **Recursive** jika ada
5. Klik **Change Permissions**

## Langkah 6: Test Website

1. Buka website Anda: `http://namaanda.infinityfreeapp.com`
2. Anda akan melihat homepage dengan daftar akun Free Fire
3. **Test Login Admin:**
   - URL: `http://namaanda.infinityfreeapp.com/admin`
   - Username: `xyraofficial`
   - Password: `xyra2005?`

## ✅ Checklist Setup

- [ ] Database sudah dibuat di cPanel
- [ ] File `database.sql` sudah di-import
- [ ] Semua file sudah di-upload ke folder `htdocs`
- [ ] File `config.php` sudah diedit dengan info database yang benar
- [ ] Folder `uploads` permission sudah 755
- [ ] Website bisa diakses dan tampil normal
- [ ] Admin bisa login ke panel admin

## 🚨 Troubleshooting

### Error: Database connection failed

**Penyebab:** Konfigurasi database di `config.php` salah

**Solusi:**
1. Cek kembali DB_HOST, DB_USER, DB_PASS, DB_NAME
2. Pastikan info nya sama persis dengan yang di cPanel
3. Jangan ada spasi atau typo

### Error: Duplicate Entry untuk Username/Payment Method

**Penyebab:** Data sudah pernah di-import sebelumnya

**Solusi:**
- File `database.sql` sudah menggunakan `INSERT IGNORE`
- Aman untuk import ulang, akan skip data yang sudah ada
- **ATAU** hapus semua data di tabel lalu import ulang

### Error: Access Denied saat import SQL

**Penyebab:** File SQL masih ada command CREATE DATABASE

**Solusi:**
- File `database.sql` sudah diperbaiki (tanpa CREATE DATABASE)
- Database harus dibuat via cPanel dulu, baru import SQL

### Website Error 500

**Penyebab:** Permission folder atau file bermasalah

**Solusi:**
1. Set semua folder PHP menjadi 755
2. Set semua file PHP menjadi 644
3. Khusus folder `uploads` harus 755

### Upload Bukti Pembayaran Gagal

**Penyebab:** Folder uploads tidak writable

**Solusi:**
1. Set folder `uploads` permission 755
2. Pastikan folder ada dan tidak kosong (ada file .gitkeep)

## 📞 Support

Jika masih ada masalah, cek:
1. Error log di cPanel → Error Log
2. PHP version harus 7.4 atau lebih baru
3. MySQL harus aktif

## 🎯 Setelah Setup

1. **Login sebagai Admin**
2. **Update Payment Settings:**
   - Masuk ke Admin Panel → Payment
   - Update nomor DANA, OVO, SeaBank Anda
   - Simpan perubahan
3. **Test Order Flow:**
   - Daftar user baru
   - Beli akun
   - Upload bukti bayar
   - Approve dari admin panel
4. **Ready to Go!** 🚀
