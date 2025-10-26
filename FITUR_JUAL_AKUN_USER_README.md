# Fitur Jual Akun User - Panduan Instalasi & Penggunaan

## ⚠️ STATUS: Dalam Pengembangan

Fitur ini sedang dalam tahap pengembangan akhir. Beberapa komponen sudah berfungsi, namun masih perlu testing menyeluruh.

## 📋 Yang Sudah Dikerjakan

### ✅ Fitur yang Sudah Berfungsi:

1. **Sistem Verifikasi User**
   - Admin bisa verifikasi/unverifikasi user di halaman Admin > Users
   - User terverifikasi mendapat badge centang biru (✓)
   - Admin mendapat badge khusus "✓ ADMIN"

2. **Halaman Jual Akun untuk User** (`sell_account.php`)
   - User terverifikasi bisa mengajukan akun FF untuk dijual
   - Form lengkap dengan detail akun dan credentials
   - Validasi hanya untuk user terverifikasi

3. **Halaman Akun Saya** (`my_sales.php`)
   - User bisa melihat semua akun yang sudah diajukan
   - Statistik lengkap (pending, approved, rejected, sold)
   - Notifikasi catatan dari admin

4. **Halaman Admin Kelola Akun User** (`admin/user_products.php`)
   - Admin bisa review akun yang diajukan user
   - Admin bisa approve/reject dengan catatan
   - Statistik lengkap

5. **Integrasi ke Storefront** (`index.php`)
   - Akun yang disetujui admin muncul di halaman utama
   - Badge "👤 User" untuk membedakan produk user
   - Merged dengan produk admin

6. **Checkout untuk Produk User** (`checkout.php`)
   - Bisa checkout produk dari user
   - Account credentials otomatis di-copy ke order

### ⚙️ Instalasi Database

Jalankan script SQL berikut untuk mengaktifkan fitur:

```bash
mysql -u root -p freefire_store < update_database_user_sales.sql
```

Atau melalui phpMyAdmin:
1. Buka phpMyAdmin
2. Pilih database `freefire_store`
3. Klik tab "SQL"
4. Copy-paste isi file `update_database_user_sales.sql`
5. Klik "Go" / "Jalankan"

### 🔧 Yang Perlu Diselesaikan

Untuk menyelesaikan fitur ini sepenuhnya, perlu dilakukan:

1. **Update `dashboard.php`**
   - Modify query untuk fetch product dari tabel yang benar berdasarkan `product_source`
   - Jika `product_source = 'user'`, fetch dari `user_products`
   - Jika `product_source = 'admin'`, fetch dari `products`

2. **Update `order_detail.php` (User)**
   - Sama seperti dashboard, perlu fetch dari tabel yang benar
   - Tampilkan badge "👤 User" jika produk dari user

3. **Update `admin/order_detail.php`**
   - Fetch product dari tabel yang benar
   - Tampilkan info seller jika produk dari user

4. **Fix Status Transition**
   - Saat payment ditolak, kembalikan status user_product ke 'approved'
   - Saat payment approved, ubah status ke 'sold'

### 📝 Contoh Code untuk Update

**Untuk `dashboard.php`, ubah query:**

```php
// SEBELUM
$stmt = $pdo->prepare("SELECT o.*, p.title, p.level, p.rank_tier FROM orders o JOIN products p ON o.product_id = p.id WHERE o.user_id = ? ORDER BY o.created_at DESC");

// SESUDAH
$stmt = $pdo->prepare("
    SELECT o.*, 
           COALESCE(p.title, up.title) as title,
           COALESCE(p.level, up.level) as level,
           COALESCE(p.rank_tier, up.rank_tier) as rank_tier,
           o.product_source
    FROM orders o 
    LEFT JOIN products p ON o.product_id = p.id AND (o.product_source = 'admin' OR o.product_source IS NULL)
    LEFT JOIN user_products up ON o.product_id = up.id AND o.product_source = 'user'
    WHERE o.user_id = ? 
    ORDER BY o.created_at DESC
");
```

**Untuk `order_detail.php`, ubah query:**

```php
// SEBELUM
$stmt = $pdo->prepare("SELECT o.*, p.title, p.level... FROM orders o JOIN products p ON...");

// SESUDAH
$stmt = $pdo->prepare("
    SELECT o.*, 
           COALESCE(p.title, up.title) as title,
           COALESCE(p.level, up.level) as level,
           ... (semua field yang diperlukan)
    FROM orders o 
    LEFT JOIN products p ON o.product_id = p.id AND (o.product_source = 'admin' OR o.product_source IS NULL)
    LEFT JOIN user_products up ON o.product_id = up.id AND o.product_source = 'user'
    WHERE o.id = ? AND o.user_id = ?
");
```

### 🧪 Testing yang Diperlukan

1. **Test End-to-End Flow:**
   - User terverifikasi ajukan akun → Admin approve → Muncul di storefront → Buyer checkout → Payment → Delivery credentials

2. **Test Edge Cases:**
   - Payment ditolak → Status akun kembali available
   - Order dibatalkan → Status akun kembali available
   - User yang belum terverifikasi coba akses sell_account.php

3. **Test UI/UX:**
   - Responsive di mobile
   - Badge terlihat jelas
   - Form validation

### 📚 Dokumentasi Tambahan

Lihat `CHANGELOG.md` untuk detail lengkap semua perbaikan yang sudah dilakukan.

### ⚡ Quick Start untuk Development

1. Install database schema
2. Login sebagai admin (username: `xyraofficial`, password: `xyra2005?`)
3. Verifikasi user di Admin > Users
4. Login sebagai user terverifikasi
5. Klik "Jual Akun" di navbar
6. Ajukan akun baru
7. Kembali ke admin dan approve di "Akun User"
8. Logout dan lihat di homepage, akun akan muncul
9. Test checkout

---

**Catatan:** Fitur ini 80% selesai. Yang tersisa adalah update query di beberapa halaman untuk fetch product dari tabel yang benar. Semua logic dan UI sudah siap.
