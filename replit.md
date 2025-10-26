# Free Fire Account Store - Xyra FF Store

## Project Overview
Complete web-based Free Fire account store with Indonesian payment integration (DANA, OVO, SeaBank) and comprehensive admin management system. Built for InfinityFree hosting compatibility using PHP and MySQL.

## Tech Stack
- **Backend**: PHP 8.2 with PDO for database operations
- **Database**: MySQL/MariaDB with relational schema
- **Frontend**: Tailwind CSS via CDN, Vanilla JavaScript
- **Fonts**: Poppins & Inter from Google Fonts
- **Hosting Target**: InfinityFree shared hosting (htdocs compatible)

## Project Architecture

### Core Files
- `config.php` - Configuration constants and security helpers
- `db.php` - PDO database connection
- `database.sql` - Complete database schema with sample data

### User Interface
- `index.php` - Homepage with product listings, Get Started button, complete footer, and AI Chat Widget
- `login.php` - User authentication with ban/mute check
- `register.php` - New user registration
- `complete_profile.php` - Profile completion with verification status
- `checkout.php` - Purchase flow with payment integration
- `dashboard.php` - User order tracking with mute warning
- `order_detail.php` - Detailed order view
- `notifications.php` - View and manage notifications from admin (with delete feature)
- `contact.php` - Contact page with WhatsApp and Email templates
- `about.php` - About page with website info and statistics
- `privacy.php` - Privacy policy
- `disclaimer.php` - Disclaimer and terms
- `user_nav.php` - User navigation component with reordered menu
- `logout.php` - Session termination

### Admin Panel (`admin/` directory)
- `index.php` - Admin dashboard with statistics
- `orders.php` - Order management list
- `order_detail.php` - Order approval/rejection with account delivery
- `users.php` - User management
- `payment_settings.php` - Configure DANA, OVO, SeaBank details with real icons
- `messages.php` - Send messages/notifications to users (all or specific)
- `setup_notifications.php` - Setup notification system database table

## Database Schema

### Tables
1. **users** - User accounts (customers + admin)
2. **products** - Free Fire accounts for sale
3. **orders** - Purchase transactions with payment tracking
4. **payment_settings** - Payment gateway configuration
5. **notifications** - Admin messages/notifications to users

### Key Relationships
- `orders.user_id` → `users.id`
- `orders.product_id` → `products.id`
- `notifications.user_id` → `users.id` (NULL for broadcast to all)
- `notifications.created_by` → `users.id` (admin who sent)

## Security Features
- Password hashing with `password_hash()`
- Prepared statements for all SQL queries
- Input sanitization via `sanitize_input()`
- Session-based authentication
- Admin role checking
- File upload validation (type, size)

## Admin Credentials
- **Username**: `xyraofficial`
- **Password**: `xyra2005?`
- Pre-seeded in database.sql

## Color Scheme
- Primary: `#FF6B35` (Free Fire Orange)
- Secondary: `#1E3A8A` (Deep Blue)
- Success: `#10B981` (Green)
- Warning: `#F59E0B` (Amber)
- Background: `#F8FAFC` (Light Grey)
- Text: `#1F2937` (Dark Grey)

## User Flow
1. User registers/logs in
2. Browses available Free Fire accounts
3. Selects account and proceeds to checkout
4. Chooses payment method (DANA/OVO/SeaBank)
5. Uploads payment proof
6. Order status: Pending → Admin reviews → Approved/Rejected
7. If approved, account details delivered via order detail page
8. Admin marks as completed

## Admin Workflow
1. Login to admin panel
2. View dashboard statistics
3. Check pending orders
4. Review payment proof
5. Add account credentials (email/password)
6. Approve or reject order
7. Mark completed transactions
8. Send notifications/messages to users (Pesan menu)
   - Choose to send to all users or specific user
   - Select message template and type
   - Preview message before sending

## Deployment Notes

### For Railway (Recommended for Production)
See `RAILWAY_DEPLOYMENT.md` for complete guide including:
- GitHub push instructions
- Railway MySQL setup
- Environment variables configuration
- Database import steps
- Domain setup

**Quick Start:**
1. Push to GitHub
2. Create Railway project and MySQL service
3. Set environment variables (DB_HOST, DB_USER, DB_PASS, DB_NAME, SITE_URL)
4. Import database.sql
5. Deploy!

### For InfinityFree/ByetHost
1. Upload all files to `htdocs/`
2. Create MySQL database via cPanel
3. Import `b15_40251191_xyra_database.sql`
4. Create `.env` file or use default credentials in config.php
5. Set `uploads/` folder to 755 permissions
6. Access site at your hosting URL

### For Localhost Testing
1. Install XAMPP/WAMP/MAMP
2. Copy files to web root
3. Import database.sql to phpMyAdmin
4. Create `.env` file or use default credentials
5. Access http://localhost:5000

## Recent Changes
- **2025-10-26**: Project Restructure for Railway/GitHub Deployment
  - ✅ Removed AI Chat Agent files (chat_agent.php, chat_widget.php)
  - ✅ Moved all files from `htdocs/` to root directory for Railway compatibility
  - ✅ **SECURITY FIX**: Updated config.php to use environment variables instead of hardcoded credentials
  - ✅ Created `.env.example` template for environment variables
  - ✅ Updated `.gitignore` to protect sensitive files (.env)
  - ✅ Created `nixpacks.toml` for Railway PHP build configuration
  - ✅ Created `RAILWAY_DEPLOYMENT.md` with complete deployment guide
  - **Important**: All database credentials now use environment variables (getenv)
  - **Breaking Change**: htdocs folder removed - all files now in root

- **2025-10-25 (Part 4)**: Navigation Reorder & AI Chat Agent (REMOVED)
  - Reordered navigation menu: "Halo, User!" now appears first, followed by Tentang Kami, Hubungi Kami, Beranda
  - Fixed all navigation links to use relative paths (removed leading slash) to prevent 404 errors
  - Redesigned footer to 4-column responsive layout (About, Menu, Legal, Contact)
  - ~~Integrated Google AI Studio (Gemini) for AI chat assistant~~ (REMOVED on 2025-10-26)
  - ~~Created floating chat widget on bottom-left for logged-in users~~ (REMOVED on 2025-10-26)

- **2025-10-25 (Part 3)**: Added Support & Information Pages
  - Created contact.php with WhatsApp and Email templates (auto-populate user info when logged in)
  - Created about.php with website info, statistics, and safe admin branding
  - Created privacy.php with comprehensive privacy policy
  - Created disclaimer.php with terms and conditions
  - Updated navigation (user_nav.php) with About and Contact links
  - Updated homepage footer (index.php) with complete footer including Quick Links and Legal sections
  - All pages have proper error handling with try/catch for database queries
  - Admin info uses generic "Xyra Official Support" branding (privacy protected)
  - All pages work even if database tables are missing (graceful fallbacks)

- **2025-10-25 (Part 2)**: User Management & Ban/Mute Features
  - Implemented "Dalam Proses Verifikasi" status for pending users
  - Added delete notification feature with bulk delete option (restricted to user's own notifications)
  - Fixed admin panel user management table (fully responsive with vertical action buttons)
  - Implemented ban/mute functionality (banned users blocked from login, muted users get dashboard warning)
  - Created support/contact system with WhatsApp and Email templates
  - All database queries wrapped in try/catch with graceful error handling

- **2025-10-25 (Part 1)**: Major UI/UX improvements and notification system
  - Added "Get Started" button to homepage for better user onboarding
  - Fixed payment settings page layout (no longer cut off, fully responsive)
  - Replaced payment method icons with real DANA, OVO, SeaBank logos
  - Changed admin badge from SVG to stylish "Admin" text badge
  - Implemented complete notification system:
    - Admin can send messages to all users or specific users
    - Beautiful message templates (Info, Announcement, Warning, Success, Urgent)
    - Live preview of messages before sending
    - Notification bell icon in user navigation with unread count badge
    - User notifications page with mark as read functionality
  - Improved mobile responsiveness across all pages

- **2025-10-24**: Initial project creation
  - Complete authentication system
  - Product catalog with checkout
  - Payment integration UI for Indonesian methods
  - Admin panel with full order management
  - User and payment settings management
  - Responsive gaming-themed design

## User Preferences
- Target platform: InfinityFree hosting
- Language: Indonesian (Bahasa Indonesia)
- Payment methods: DANA, OVO, SeaBank
- Design inspiration: Codashop, UniPin
- Color scheme: Free Fire branding

## Features

### User Features
- Browse Free Fire accounts with detailed information
- Get Started button for easy onboarding
- Secure login and registration system
- Order tracking dashboard
- Real-time notification system with unread badges
- View all notifications from admin
- Mark notifications as read/unread
- Mobile-responsive design

### Admin Features
- Comprehensive admin panel with "Admin" badge
- Order management (approve/reject/complete)
- User management with verification system
- Payment settings with real DANA/OVO/SeaBank logos
- Notification/Message system:
  - Send to all users or specific users
  - Multiple templates (Announcement, Promo, Reminder, etc.)
  - Message types (Info, Warning, Success, Urgent)
  - Live preview before sending
  - View recent sent messages

## Future Enhancements
- Real payment gateway API integration (Midtrans, Xendit, Tripay)
- Automated email delivery of account details
- Push notifications for mobile devices
- Product inventory with stock tracking
- Sales analytics and revenue reports
- CSRF token protection for forms
- Enhanced MIME type validation for uploads
- Message scheduling for notifications
- User notification preferences
