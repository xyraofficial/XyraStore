<?php
require_once __DIR__ . '/db.php';
$stmt = $pdo->prepare("SELECT * FROM users");
$stmt->execute();

// Navigation component untuk user dengan badge verifikasi
$user_verified = false;
$unread_count = 0;

if (isset($_SESSION['user_id'])) {
    try {
        $stmt = $pdo->prepare("SELECT is_verified FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user_data = $stmt->fetch();
        $user_verified = $user_data && $user_data['is_verified'];
    } catch (PDOException $e) {
        $user_verified = false;
    }
    
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM notifications WHERE (user_id = ? OR user_id IS NULL) AND is_read = 0");
        $stmt->execute([$_SESSION['user_id']]);
        $result = $stmt->fetch();
        $unread_count = $result ? $result['count'] : 0;
    } catch (PDOException $e) {
        $unread_count = 0;
    }
}
?>
<style>
    @keyframes glow {
        0%, 100% {
            text-shadow: 0 0 10px rgba(255, 107, 53, 0.5),
                         0 0 20px rgba(255, 107, 53, 0.3);
        }
        50% {
            text-shadow: 0 0 20px rgba(255, 107, 53, 0.8),
                         0 0 30px rgba(255, 107, 53, 0.5),
                         0 0 40px rgba(255, 107, 53, 0.3);
        }
    }
    
    .logo-glow {
        animation: glow 3s ease-in-out infinite;
        transition: all 0.3s ease;
    }
    
    .logo-glow:hover {
        transform: scale(1.05);
    }
</style>
<nav class="bg-gradient-to-r from-ff-blue to-gray-900 shadow-lg sticky top-0 z-50">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <div class="flex items-center">
                <a href="index.php" class="text-xl md:text-2xl font-bold text-ff-orange hover:text-orange-400 transition logo-glow"><?php echo SITE_NAME; ?></a>
            </div>
            
            <!-- Mobile Menu Toggle -->
            <button id="mobile-menu-toggle" class="md:hidden text-white focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
            
            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-3">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="text-white flex items-center space-x-2">
                        <span>Halo, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                        <?php if ($_SESSION['is_admin']): ?>
                            <span class="inline-flex items-center px-3 py-1 bg-gradient-to-r from-ff-orange to-orange-600 rounded-full shadow-lg" title="Admin">
                                <span class="text-white font-bold text-xs uppercase tracking-wider">Admin</span>
                            </span>
                        <?php elseif ($user_verified): ?>
                            <span class="inline-flex items-center" title="User Terverifikasi">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12" cy="12" r="10" fill="#1DA1F2"/>
                                    <path d="M9 12L11 14L15 10" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                        <?php endif; ?>
                    </span>
                    <a href="about.php" class="text-white hover:text-ff-orange transition text-sm">Tentang Kami</a>
                    <a href="contact.php" class="text-white hover:text-ff-orange transition text-sm">Hubungi Kami</a>
                    <a href="index.php" class="text-white hover:text-ff-orange transition text-sm">Beranda</a>
                    <a href="dashboard.php" class="text-white hover:text-ff-orange transition text-sm">Dashboard</a>
                    <a href="my_sales.php" class="text-white hover:text-ff-orange transition text-sm">Jual Akun</a>
                    <a href="notifications.php" class="relative text-white hover:text-ff-orange transition text-sm" title="Notifikasi">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        <?php if ($unread_count > 0): ?>
                            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center font-bold">
                                <?php echo $unread_count > 9 ? '9+' : $unread_count; ?>
                            </span>
                        <?php endif; ?>
                    </a>
                    <a href="settings.php" class="relative text-white hover:text-ff-orange transition text-sm" title="Profil">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </a>
                    <?php if ($_SESSION['is_admin']): ?>
                        <a href="admin/index.php" class="bg-ff-orange hover:bg-orange-600 text-white px-3 py-2 rounded-lg transition text-sm">Admin Panel</a>
                    <?php endif; ?>
                    <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg transition text-sm">Logout</a>
                <?php else: ?>
                    <a href="index.php" class="text-white hover:text-ff-orange transition text-sm">Beranda</a>
                    <a href="about.php" class="text-white hover:text-ff-orange transition text-sm">Tentang</a>
                    <a href="contact.php" class="text-white hover:text-ff-orange transition text-sm">Kontak</a>
                    <a href="login.php" class="text-white hover:text-ff-orange transition text-sm">Login</a>
                    <a href="register.php" class="bg-ff-orange hover:bg-orange-600 text-white px-4 py-2 rounded-lg transition text-sm">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden pb-4">
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="text-white py-2 flex items-center space-x-2">
                    <span>Halo, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                    <?php if ($_SESSION['is_admin']): ?>
                        <span class="inline-flex items-center px-3 py-1 bg-gradient-to-r from-ff-orange to-orange-600 rounded-full shadow-lg" title="Admin">
                            <span class="text-white font-bold text-xs uppercase tracking-wider">Admin</span>
                        </span>
                    <?php elseif ($user_verified): ?>
                        <span class="inline-flex items-center" title="User Terverifikasi">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="12" r="10" fill="#1DA1F2"/>
                                <path d="M9 12L11 14L15 10" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    <?php endif; ?>
                </div>
                <a href="about.php" class="block text-white hover:text-ff-orange transition py-2">ℹ️ Tentang Kami</a>
                <a href="contact.php" class="block text-white hover:text-ff-orange transition py-2">📞 Hubungi Kami</a>
                <a href="index.php" class="block text-white hover:text-ff-orange transition py-2">🏠 Beranda</a>
                <a href="dashboard.php" class="block text-white hover:text-ff-orange transition py-2">📊 Dashboard</a>
                <a href="my_sales.php" class="block text-white hover:text-ff-orange transition py-2">💰 Jual Akun</a>
                <a href="notifications.php" class="block text-white hover:text-ff-orange transition py-2">
                    🔔 Notifikasi
                    <?php if ($unread_count > 0): ?>
                        <span class="bg-red-500 text-white text-xs rounded-full px-2 py-0.5 ml-2"><?php echo $unread_count; ?></span>
                    <?php endif; ?>
                </a>
                <a href="settings.php" class="block text-white hover:text-ff-orange transition py-2">👤 Profil & Settings</a>
                <?php if ($_SESSION['is_admin']): ?>
                    <a href="admin/index.php" class="block bg-ff-orange hover:bg-orange-600 text-white px-3 py-2 rounded-lg mt-2 text-center">Admin Panel</a>
                <?php endif; ?>
                <a href="logout.php" class="block bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg mt-2 text-center">Logout</a>
            <?php else: ?>
                <a href="index.php" class="block text-white hover:text-ff-orange transition py-2">🏠 Beranda</a>
                <a href="about.php" class="block text-white hover:text-ff-orange transition py-2">ℹ️ Tentang Kami</a>
                <a href="contact.php" class="block text-white hover:text-ff-orange transition py-2">📞 Hubungi Kami</a>
                <a href="login.php" class="block text-white hover:text-ff-orange transition py-2">🔐 Login</a>
                <a href="register.php" class="block bg-ff-orange hover:bg-orange-600 text-white px-3 py-2 rounded-lg mt-2 text-center">Daftar Sekarang</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<script>
    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    
    if (mobileMenuToggle) {
        mobileMenuToggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }
</script>
