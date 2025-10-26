# Panduan Deploy ke Railway

## Persiapan

1. **Push Project ke GitHub**
   ```bash
   git init
   git add .
   git commit -m "Initial commit"
   git branch -M main
   git remote add origin https://github.com/username/xyra-ff-store.git
   git push -u origin main
   ```

2. **Buat Database MySQL di Railway**
   - Buka [Railway.app](https://railway.app)
   - Login dengan GitHub
   - Klik "New Project"
   - Pilih "Provision MySQL"
   - Salin kredensial database yang diberikan

## Konfigurasi Railway

### 1. Deploy dari GitHub

1. Di Railway dashboard, klik "New Project"
2. Pilih "Deploy from GitHub repo"
3. Pilih repository Xyra FF Store
4. Railway akan otomatis detect PHP dan deploy

### 2. Set Environment Variables

Di Railway dashboard, buka tab **Variables** dan tambahkan:

```
DB_HOST=containers-us-west-xxx.railway.app
DB_USER=root
DB_PASS=xxxxxxxxxxxx
DB_NAME=railway
SITE_NAME=Xyra FF Store
SITE_URL=https://your-app.railway.app
```

> **Catatan:** Ganti dengan kredensial database Railway Anda yang sebenarnya

### 3. Import Database

1. Download file `b15_40251191_xyra_database.sql`
2. Di Railway, buka MySQL service
3. Klik "Connect" dan salin connection string
4. Gunakan MySQL client atau phpMyAdmin untuk import:

```bash
mysql -h containers-us-west-xxx.railway.app -u root -p railway < b15_40251191_xyra_database.sql
```

### 4. Setup Nixpacks (Build Configuration)

Railway menggunakan Nixpacks untuk build PHP. Buat file `nixpacks.toml`:

```toml
[phases.setup]
nixPkgs = ['php82', 'php82Extensions.pdo', 'php82Extensions.pdo_mysql', 'php82Extensions.mbstring']

[start]
cmd = "php -S 0.0.0.0:$PORT"
```

### 5. Domain Custom (Opsional)

1. Di Railway dashboard, buka tab "Settings"
2. Scroll ke "Domains"
3. Klik "Generate Domain" atau tambahkan custom domain

## Troubleshooting

### Database Connection Error
- Pastikan environment variables sudah benar
- Cek apakah MySQL service sudah running
- Verifikasi database sudah di-import

### Upload Folder Error
- Railway menggunakan ephemeral storage
- Untuk production, gunakan S3 atau Cloudinary untuk uploads
- Atau gunakan Railway Volume (persistent storage)

### Session Error
- Pastikan PHP session directory writable
- Railway mungkin perlu konfigurasi session.save_path

## Production Checklist

- [ ] Environment variables sudah diset
- [ ] Database sudah di-import
- [ ] Upload folder sudah dikonfigurasi (S3/Cloudinary)
- [ ] SSL/HTTPS aktif (otomatis di Railway)
- [ ] Admin account sudah dibuat
- [ ] Payment settings sudah dikonfigurasi
- [ ] Test semua fitur (login, order, payment)

## Resources

- [Railway Documentation](https://docs.railway.app)
- [PHP on Railway](https://docs.railway.app/languages/php)
- [Railway MySQL](https://docs.railway.app/databases/mysql)
