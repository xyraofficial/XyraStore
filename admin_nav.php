<?php
// Navigation component untuk admin dengan badge verifikasi
?>
<nav class="bg-gradient-to-r from-ff-blue to-gray-900 shadow-lg sticky top-0 z-50">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <div class="flex items-center space-x-2">
                <h1 class="text-xl md:text-2xl font-bold text-ff-orange">🔥 <?php echo isset($page_title) ? $page_title : 'Admin Panel'; ?></h1>
                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                    <span class="inline-flex items-center px-3 py-1 bg-gradient-to-r from-ff-orange to-orange-600 rounded-full shadow-lg" title="Admin">
                        <span class="text-white font-bold text-xs md:text-sm uppercase tracking-wider">Admin</span>
                    </span>
                <?php endif; ?>
            </div>
            
            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-3">
                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                    <a href="/admin/index.php" class="text-white hover:text-ff-orange transition text-sm">Dashboard</a>
                    <a href="/admin/products.php" class="text-white hover:text-ff-orange transition text-sm">Produk</a>
                    <a href="/admin/orders.php" class="text-white hover:text-ff-orange transition text-sm">Pesanan</a>
                    <a href="/admin/users.php" class="text-white hover:text-ff-orange transition text-sm">Users & Akun</a>
                    <a href="/admin/payment_settings.php" class="text-white hover:text-ff-orange transition text-sm">Payment</a>
                    <a href="/admin/messages.php" class="text-white hover:text-ff-orange transition text-sm">Pesan</a>
                    <a href="/admin/admin_settings.php" class="text-white hover:text-ff-orange transition text-sm">Settings</a>
                    <a href="/admin/http_test.php" class="text-white hover:text-ff-orange transition text-sm">HTTP Test</a>
                <?php endif; ?>
                <a href="/index.php" class="text-white hover:text-ff-orange transition text-sm">Beranda</a>
                <a href="/logout.php" class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg transition text-sm">Logout</a>
            </div>
            
            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" class="md:hidden text-white focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden pb-4">
            <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                <a href="/admin/index.php" class="block text-white hover:text-ff-orange transition py-2">Dashboard</a>
                <a href="/admin/products.php" class="block text-white hover:text-ff-orange transition py-2">Produk</a>
                <a href="/admin/orders.php" class="block text-white hover:text-ff-orange transition py-2">Pesanan</a>
                <a href="/admin/users.php" class="block text-white hover:text-ff-orange transition py-2">Users & Akun</a>
                <a href="/admin/payment_settings.php" class="block text-white hover:text-ff-orange transition py-2">Payment</a>
                <a href="/admin/messages.php" class="block text-white hover:text-ff-orange transition py-2">Pesan</a>
                <a href="/admin/admin_settings.php" class="block text-white hover:text-ff-orange transition py-2">Settings</a>
                <a href="/admin/http_test.php" class="block text-white hover:text-ff-orange transition py-2">HTTP Test</a>
            <?php endif; ?>
            <a href="/index.php" class="block text-white hover:text-ff-orange transition py-2">Beranda</a>
            <a href="/logout.php" class="block bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg transition mt-2 text-center">Logout</a>
        </div>
    </div>
</nav>

<script>
document.getElementById('mobile-menu-btn').addEventListener('click', function() {
    const menu = document.getElementById('mobile-menu');
    menu.classList.toggle('hidden');
});
</script>
