# 🎮 Xyra FF Store - Free Fire Account Marketplace

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=flat&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat&logo=mysql)
![Tailwind CSS](https://img.shields.io/badge/Tailwind-3.0-06B6D4?style=flat&logo=tailwindcss)
![License](https://img.shields.io/badge/License-MIT-green)

> Platform jual beli akun Free Fire terpercaya dengan sistem pembayaran lokal Indonesia (DANA, OVO, SeaBank).

## ✨ Features

### 🛍️ User Features
- ✅ Registrasi dan login dengan sistem autentikasi aman
- 🎮 Browse akun Free Fire dengan detail lengkap (level, rank, diamonds, skins)
- 🛒 Sistem checkout dan pembayaran
- 💰 3 Metode pembayaran: DANA, OVO, SeaBank
- 📱 Upload bukti pembayaran
- 📊 Dashboard untuk tracking pesanan
- 🔔 Sistem notifikasi real-time dari admin
- 📱 Mobile-responsive design

### 👨‍💼 Admin Features
- 🎛️ Dashboard admin dengan statistik lengkap
- 📦 Order management (Approve/Reject/Complete)
- 👥 User management & verification
- ⚙️ Payment settings konfigurasi
- 📧 Notification/Message system ke users
- 🎮 Delivery akun details ke pembeli

## 🚀 Quick Start

### Railway Deployment (Recommended)

1. **Fork/Clone Repository**
   ```bash
   git clone https://github.com/yourusername/xyra-ff-store.git
   cd xyra-ff-store
   ```

2. **Deploy to Railway**
   - Buka [Railway.app](https://railway.app)
   - New Project → Deploy from GitHub
   - Provision MySQL database
   - Set environment variables (lihat `.env.example`)

3. **Import Database**
   ```bash
   mysql -h YOUR_HOST -u root -p railway < b15_40251191_xyra_database.sql
   ```

📖 **Panduan lengkap:** [RAILWAY_DEPLOYMENT.md](./RAILWAY_DEPLOYMENT.md)

### Local Development

1. **Requirements**
   - PHP 8.2+ (or 7.4+)
   - MySQL 8.0+
   - Composer (optional)

2. **Setup**
   ```bash
   # Clone repository
   git clone https://github.com/yourusername/xyra-ff-store.git
   cd xyra-ff-store

   # Copy environment variables
   cp .env.example .env

   # Edit .env with your database credentials
   nano .env

   # Import database
   mysql -u root -p < b15_40251191_xyra_database.sql

   # Start PHP server
   php -S 0.0.0.0:5000
   ```

3. **Access**
   - Website: http://localhost:5000
   - Admin Panel: http://localhost:5000/admin

### InfinityFree Hosting

📖 **Panduan lengkap:** [INFINITYFREE_SETUP.md](./INFINITYFREE_SETUP.md)

1. Buat database di cPanel → MySQL Databases
2. Import `b15_40251191_xyra_database.sql` via phpMyAdmin
3. Upload semua file ke folder `htdocs`
4. Set environment variables atau edit `config.php`
5. Set permission folder `uploads/` menjadi 755

## 🔐 Default Credentials

**Admin Account:**
- Username: `xyraofficial`
- Password: `xyra2005?`

⚠️ **Penting:** Segera ganti password setelah login pertama!

## 📁 Project Structure

```
xyra-ff-store/
├── admin/                  # Admin panel
│   ├── index.php          # Dashboard
│   ├── orders.php         # Order management
│   ├── users.php          # User management
│   ├── messages.php       # Send notifications
│   └── ...
├── uploads/               # User uploads (payment proofs)
├── config.php             # Configuration (uses env variables)
├── db.php                 # Database connection
├── index.php              # Homepage
├── login.php              # Authentication
├── checkout.php           # Checkout process
├── dashboard.php          # User dashboard
├── notifications.php      # User notifications
└── ...
```

## 🎨 Tech Stack

- **Backend:** PHP 8.2 with PDO
- **Database:** MySQL 8.0
- **Frontend:** Tailwind CSS, Vanilla JavaScript
- **Fonts:** Poppins & Inter (Google Fonts)
- **Design:** Gaming-themed, inspired by Codashop & UniPin

## 🔒 Security Features

- ✅ Password hashing with `password_hash()`
- ✅ Prepared statements (SQL injection protection)
- ✅ Input sanitization
- ✅ Session-based authentication
- ✅ Environment variables for credentials
- ✅ File upload validation
- ✅ Admin role checking

## 🌍 Environment Variables

```env
DB_HOST=your_database_host
DB_USER=your_database_user
DB_PASS=your_database_password
DB_NAME=your_database_name
SITE_NAME=Xyra FF Store
SITE_URL=https://your-domain.com
```

Lihat `.env.example` untuk template lengkap.

## 📊 Database Schema

- **users** - Customer & admin accounts (dengan ban/mute system)
- **products** - Free Fire accounts for sale
- **orders** - Purchase transactions
- **payment_settings** - Payment gateway config (DANA, OVO, SeaBank)
- **notifications** - Admin messages to users

## 🎯 User Flow

1. User register/login
2. Browse Free Fire accounts
3. Select account → Checkout
4. Choose payment method (DANA/OVO/SeaBank)
5. Upload payment proof
6. Admin reviews → Approve/Reject
7. Account details delivered
8. Order completed

## 🛠️ Admin Workflow

1. Login to admin panel
2. View dashboard statistics
3. Review pending orders
4. Check payment proof
5. Add account credentials
6. Approve/reject orders
7. Send notifications to users
8. Mark completed transactions

## 💳 Payment Gateway Setup

1. Login sebagai admin
2. Klik menu "Payment Settings"
3. Update data untuk setiap metode:
   - **DANA**: Nomor telepon DANA
   - **OVO**: Nomor telepon OVO
   - **SeaBank**: Nomor rekening SeaBank
4. Tambahkan instruksi pembayaran
5. Aktifkan/nonaktifkan metode sesuai kebutuhan

## 🔧 Troubleshooting

### Error: Database Connection Failed
- Pastikan environment variables sudah benar
- Cek apakah database sudah dibuat dan terisi

### Upload Bukti Pembayaran Gagal
- Pastikan folder `uploads/` ada dan memiliki permission 755
- Cek ukuran file tidak melebihi 5MB

### Admin Tidak Bisa Login
- Username: `xyraofficial` / Password: `xyra2005?`
- Pastikan database sudah di-import

## 📝 License

MIT License - feel free to use for your own projects!

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📧 Support

- WhatsApp: +62 895-3258-44493
- Email: xyraofficialsupportsup@gmail.com

## 🔄 Recent Updates

**2025-10-26:** Project restructure for Railway/GitHub deployment
- ✅ Removed AI Chat Agent
- ✅ Moved from htdocs to root structure
- ✅ Security fix: Environment variables for credentials
- ✅ Added Railway deployment guide
- ✅ Updated documentation

**2025-10-25:** Navigation & Features
- Notification system with admin messaging
- User ban/mute functionality
- Payment settings with real logos
- Support pages (Contact, About, Privacy, Disclaimer)

---

Made with ❤️ for the Free Fire community
