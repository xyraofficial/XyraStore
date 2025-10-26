<?php
require_once 'config.php';
require_once 'db.php';

$total_users = 0;
$total_products = 0;
$total_orders = 0;

try {
    $total_users = $pdo->query("SELECT COUNT(*) FROM users WHERE is_admin = 0")->fetchColumn();
} catch (PDOException $e) {
    $total_users = 0;
}

try {
    $total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
} catch (PDOException $e) {
    $total_products = 0;
}

try {
    $total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
} catch (PDOException $e) {
    $total_orders = 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - <?php echo SITE_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'ff-orange': '#FF6B35',
                        'ff-blue': '#1E3A8A',
                        'ff-green': '#10B981',
                        'ff-gray': '#F8FAFC',
                        'ff-dark': '#1F2937',
                        'ff-warning': '#F59E0B'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-ff-gray">
    <?php 
    if (isset($_SESSION['user_id'])) {
        include 'user_nav.php'; 
    } else {
        echo '<nav class="bg-gradient-to-r from-ff-blue to-ff-orange shadow-lg">
            <div class="container mx-auto px-4 py-4">
                <div class="flex items-center justify-between">
                    <a href="index.php" class="text-2xl font-bold text-white">🔥 ' . SITE_NAME . '</a>
                    <div class="flex gap-4">
                        <a href="login.php" class="text-white hover:text-gray-200">Login</a>
                        <a href="register.php" class="bg-white text-ff-orange px-4 py-2 rounded-lg font-bold hover:bg-gray-100">Register</a>
                    </div>
                </div>
            </div>
        </nav>';
    }
    ?>
    
    <div class="container mx-auto px-4 py-12">
        <div class="max-w-6xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="text-5xl font-bold text-ff-dark mb-4">🔥 <?php echo SITE_NAME; ?></h1>
                <p class="text-xl text-gray-600">Toko Akun Free Fire Terpercaya & Termurah di Indonesia</p>
            </div>

            <!-- Admin Profile -->
            <div class="bg-gradient-to-r from-ff-blue to-ff-orange rounded-2xl shadow-2xl p-8 mb-12 text-white">
                <h2 class="text-3xl font-bold mb-6 text-center">👑 Meet The Admin</h2>
                <div class="flex flex-col md:flex-row items-center gap-8">
                    <div class="flex-shrink-0">
                        <div class="w-32 h-32 rounded-full bg-white flex items-center justify-center text-ff-orange font-bold text-4xl shadow-lg">
                            XO
                        </div>
                    </div>
                    <div class="text-center md:text-left flex-1">
                        <h3 class="text-3xl font-bold mb-3">Xyra Official</h3>
                        <p class="text-white/90 mb-4">
                            <span class="inline-block bg-white/20 px-4 py-2 rounded-full text-lg font-semibold">Administrator & Founder</span>
                        </p>
                        <div class="space-y-2 text-white/80">
                            <p>📧 Email: xyraofficialsupportsup@gmail.com</p>
                            <p>📱 WhatsApp: +62 895-3258-44493</p>
                            <p>⏰ Response Time: 1-3 Jam</p>
                        </div>
                        <div class="mt-4 flex gap-3 justify-center md:justify-start">
                            <a href="contact.php" class="bg-white text-ff-orange px-6 py-2 rounded-lg font-bold hover:bg-gray-100 transition">
                                Hubungi Kami
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                <div class="bg-white rounded-xl shadow-lg p-8 text-center transform hover:scale-105 transition">
                    <div class="text-5xl font-bold text-ff-orange mb-2"><?php echo $total_users; ?>+</div>
                    <div class="text-gray-600 font-medium">Pelanggan Puas</div>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-8 text-center transform hover:scale-105 transition">
                    <div class="text-5xl font-bold text-ff-blue mb-2"><?php echo $total_products; ?>+</div>
                    <div class="text-gray-600 font-medium">Akun Tersedia</div>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-8 text-center transform hover:scale-105 transition">
                    <div class="text-5xl font-bold text-ff-green mb-2"><?php echo $total_orders; ?>+</div>
                    <div class="text-gray-600 font-medium">Transaksi Sukses</div>
                </div>
            </div>

            <!-- About Content -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                <div class="bg-white rounded-xl shadow-lg p-8">
                    <h3 class="text-2xl font-bold text-ff-dark mb-4 flex items-center">
                        <span class="text-3xl mr-3">🎯</span> Visi Kami
                    </h3>
                    <p class="text-gray-600 leading-relaxed">
                        Menjadi platform jual beli akun Free Fire terpercaya dan teraman di Indonesia, memberikan pelayanan terbaik dan harga paling kompetitif untuk semua gamers.
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow-lg p-8">
                    <h3 class="text-2xl font-bold text-ff-dark mb-4 flex items-center">
                        <span class="text-3xl mr-3">💎</span> Misi Kami
                    </h3>
                    <p class="text-gray-600 leading-relaxed">
                        Menyediakan akun Free Fire berkualitas dengan proses transaksi yang mudah, aman, dan cepat. Memberikan kepuasan maksimal kepada setiap pelanggan kami.
                    </p>
                </div>
            </div>

            <!-- Why Choose Us -->
            <div class="bg-white rounded-xl shadow-lg p-8 mb-12">
                <h3 class="text-3xl font-bold text-ff-dark mb-8 text-center">🌟 Mengapa Pilih Kami?</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="text-center p-6">
                        <div class="text-5xl mb-4">💰</div>
                        <h4 class="font-bold text-ff-dark mb-2">Harga Termurah</h4>
                        <p class="text-gray-600 text-sm">Garansi harga paling murah se-Indonesia dengan kualitas terbaik</p>
                    </div>
                    <div class="text-center p-6">
                        <div class="text-5xl mb-4">⚡</div>
                        <h4 class="font-bold text-ff-dark mb-2">Proses Cepat</h4>
                        <p class="text-gray-600 text-sm">Akun langsung dikirim setelah pembayaran terverifikasi</p>
                    </div>
                    <div class="text-center p-6">
                        <div class="text-5xl mb-4">🔒</div>
                        <h4 class="font-bold text-ff-dark mb-2">100% Aman</h4>
                        <p class="text-gray-600 text-sm">Semua akun dijamin aman dan legal, no banned</p>
                    </div>
                    <div class="text-center p-6">
                        <div class="text-5xl mb-4">✅</div>
                        <h4 class="font-bold text-ff-dark mb-2">Terpercaya</h4>
                        <p class="text-gray-600 text-sm">Ribuan transaksi sukses dengan rating 5 bintang</p>
                    </div>
                    <div class="text-center p-6">
                        <div class="text-5xl mb-4">💬</div>
                        <h4 class="font-bold text-ff-dark mb-2">Support 24/7</h4>
                        <p class="text-gray-600 text-sm">Admin siap membantu Anda kapan saja via WhatsApp</p>
                    </div>
                    <div class="text-center p-6">
                        <div class="text-5xl mb-4">🎁</div>
                        <h4 class="font-bold text-ff-dark mb-2">Bonus Menarik</h4>
                        <p class="text-gray-600 text-sm">Dapatkan promo dan bonus spesial untuk member setia</p>
                    </div>
                </div>
            </div>

            <!-- Call to Action -->
            <div class="bg-gradient-to-r from-ff-orange to-red-600 rounded-2xl shadow-2xl p-8 text-center text-white">
                <h3 class="text-3xl font-bold mb-4">Siap Upgrade Akun Free Fire Kamu?</h3>
                <p class="text-lg mb-6">Bergabunglah dengan ribuan gamers yang sudah mempercayai kami!</p>
                <div class="flex gap-4 justify-center flex-wrap">
                    <a href="index.php" class="bg-white text-ff-orange px-8 py-3 rounded-lg font-bold hover:bg-gray-100 transition transform hover:scale-105">
                        🔥 Lihat Produk
                    </a>
                    <a href="contact.php" class="bg-ff-blue text-white px-8 py-3 rounded-lg font-bold hover:bg-blue-900 transition transform hover:scale-105">
                        📞 Hubungi Admin
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-ff-dark text-white mt-12 py-8">
        <div class="container mx-auto px-4 text-center">
            <p class="mb-2">&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All Rights Reserved.</p>
            <div class="flex gap-4 justify-center">
                <a href="privacy.php" class="hover:text-ff-orange transition">Privacy Policy</a>
                <a href="disclaimer.php" class="hover:text-ff-orange transition">Disclaimer</a>
                <a href="contact.php" class="hover:text-ff-orange transition">Contact</a>
            </div>
        </div>
    </footer>
</body>
</html>
