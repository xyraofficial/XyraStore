<?php
require_once 'config.php';
require_once 'db.php';

// Get products from admin (products table)
try {
    $stmt = $pdo->query("SELECT *, 'admin' as source FROM products WHERE status = 'available' ORDER BY created_at DESC");
    $admin_products = $stmt->fetchAll();
} catch (PDOException $e) {
    $admin_products = [];
}

// Get approved user products (user_products table)
try {
    $stmt = $pdo->query("SELECT *, 'user' as source FROM user_products WHERE status = 'approved' ORDER BY created_at DESC");
    $user_products = $stmt->fetchAll();
} catch (PDOException $e) {
    // Table might not exist yet
    $user_products = [];
}

// Merge both arrays
$products = array_merge($admin_products, $user_products);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Jual Akun Free Fire Murah & Aman</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        
        .animate-fadeIn {
            animation: fadeIn 1s ease-out forwards;
        }
        
        .animate-slideInLeft {
            animation: slideInLeft 0.8s ease-out forwards;
        }
        
        .animate-slideInRight {
            animation: slideInRight 0.8s ease-out forwards;
        }
        
        .animate-scaleIn {
            animation: scaleIn 0.6s ease-out forwards;
        }
        
        .animate-delay-100 { animation-delay: 0.1s; opacity: 0; }
        .animate-delay-200 { animation-delay: 0.2s; opacity: 0; }
        .animate-delay-300 { animation-delay: 0.3s; opacity: 0; }
        .animate-delay-400 { animation-delay: 0.4s; opacity: 0; }
        .animate-delay-500 { animation-delay: 0.5s; opacity: 0; }
        
        .product-card {
            opacity: 0;
            animation: fadeInUp 0.6s ease-out forwards;
        }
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
    <?php include 'user_nav.php'; ?>
    
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-ff-blue to-gray-900 text-white py-16">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-4xl md:text-5xl font-bold mb-4 animate-fadeInUp">Akun Free Fire Termurah & Terpercaya</h2>
            <p class="text-xl mb-8 animate-fadeInUp animate-delay-100">Koleksi akun Free Fire berkualitas dengan harga terbaik</p>
            
            <?php if (!isset($_SESSION['user_id'])): ?>
                <div class="mb-8 animate-fadeInUp animate-delay-200">
                    <a href="login.php" class="inline-block bg-ff-orange hover:bg-orange-600 text-white font-bold py-4 px-12 rounded-full text-xl transition transform hover:scale-105 shadow-xl">
                        Get Started
                    </a>
                    <div class="mt-4 text-sm">
                        <span class="text-gray-300">Sudah punya akun? </span>
                        <a href="login.php" class="text-ff-orange hover:text-orange-400 font-semibold">Login</a>
                        <span class="mx-2 text-gray-500">|</span>
                        <a href="register.php" class="text-ff-orange hover:text-orange-400 font-semibold">Signup</a>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="flex justify-center space-x-4">
                <div class="bg-white bg-opacity-20 backdrop-blur-lg rounded-lg p-4 animate-scaleIn animate-delay-300">
                    <div class="text-3xl font-bold text-ff-orange">100+</div>
                    <div class="text-sm">Akun Tersedia</div>
                </div>
                <div class="bg-white bg-opacity-20 backdrop-blur-lg rounded-lg p-4 animate-scaleIn animate-delay-400">
                    <div class="text-3xl font-bold text-ff-green">Aman</div>
                    <div class="text-sm">Terpercaya</div>
                </div>
                <div class="bg-white bg-opacity-20 backdrop-blur-lg rounded-lg p-4 animate-scaleIn animate-delay-500">
                    <div class="text-3xl font-bold text-ff-warning">24/7</div>
                    <div class="text-sm">Support</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Products Grid -->
    <div class="container mx-auto px-4 py-12">
        <h3 class="text-2xl md:text-3xl font-bold text-ff-dark mb-8 animate-fadeInUp">Akun Free Fire Tersedia</h3>
        
        <?php if (empty($products)): ?>
            <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                <p class="text-gray-600 text-lg">Belum ada akun tersedia saat ini. Silakan cek kembali nanti!</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                <?php foreach ($products as $index => $product): ?>
                    <div class="product-card bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition duration-300 transform hover:-translate-y-2" style="animation-delay: <?php echo ($index * 0.1); ?>s;">
                        <div class="bg-gradient-to-r from-ff-orange to-orange-600 h-40 md:h-48 flex items-center justify-center">
                            <div class="text-center text-white">
                                <div class="text-5xl md:text-6xl font-bold">LV <?php echo $product['level']; ?></div>
                                <div class="text-lg md:text-xl mt-2"><?php echo $product['rank_tier']; ?></div>
                            </div>
                        </div>
                        
                        <div class="p-4 md:p-6">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="text-lg md:text-xl font-bold text-ff-dark line-clamp-1 flex-1"><?php echo htmlspecialchars($product['title']); ?></h4>
                                <?php if ($product['source'] === 'user'): ?>
                                    <span class="ml-2 px-2 py-0.5 bg-purple-100 text-purple-800 rounded-full text-xs font-semibold whitespace-nowrap">👤 User</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-gray-600 mb-4 text-sm line-clamp-2"><?php echo htmlspecialchars($product['description']); ?></p>
                            
                            <div class="grid grid-cols-2 gap-2 mb-4 text-sm">
                                <div class="bg-ff-gray p-2 rounded">
                                    <div class="text-gray-600 text-xs">💎 Diamonds</div>
                                    <div class="font-bold text-ff-dark"><?php echo number_format($product['diamonds']); ?></div>
                                </div>
                                <div class="bg-ff-gray p-2 rounded">
                                    <div class="text-gray-600 text-xs">👕 Skins</div>
                                    <div class="font-bold text-ff-dark"><?php echo $product['skins']; ?></div>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <span class="text-gray-600 text-xs">Karakter:</span>
                                <p class="text-ff-dark font-medium text-sm line-clamp-2"><?php echo htmlspecialchars($product['characters']); ?></p>
                            </div>
                            
                            <div class="flex flex-col sm:flex-row justify-between items-center gap-3 mt-4">
                                <div class="text-xl md:text-2xl font-bold text-ff-orange"><?php echo format_idr($product['price']); ?></div>
                                <a href="checkout.php?id=<?php echo $product['id']; ?>&source=<?php echo $product['source']; ?>" 
                                   class="w-full sm:w-auto bg-ff-orange hover:bg-orange-600 text-white px-4 md:px-6 py-2 rounded-lg transition transform hover:scale-105 text-center text-sm md:text-base">
                                    Beli Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Footer -->
    <footer class="bg-gradient-to-r from-ff-blue to-gray-900 text-white py-8 mt-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <!-- About -->
                <div>
                    <h3 class="text-lg font-bold text-ff-orange mb-3"><?php echo SITE_NAME; ?></h3>
                    <p class="text-gray-300 text-sm leading-relaxed">Marketplace akun Free Fire terpercaya dengan harga terbaik.</p>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-bold mb-3">Menu</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="index.php" class="text-gray-300 hover:text-ff-orange transition">Beranda</a></li>
                        <li><a href="about.php" class="text-gray-300 hover:text-ff-orange transition">Tentang Kami</a></li>
                        <li><a href="contact.php" class="text-gray-300 hover:text-ff-orange transition">Hubungi Kami</a></li>
                    </ul>
                </div>
                
                <!-- Legal -->
                <div>
                    <h4 class="text-lg font-bold mb-3">Legal</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="privacy.php" class="text-gray-300 hover:text-ff-orange transition">Privacy Policy</a></li>
                        <li><a href="disclaimer.php" class="text-gray-300 hover:text-ff-orange transition">Disclaimer</a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-bold mb-3">Kontak</h4>
                    <ul class="space-y-2 text-sm">
                        <li class="text-gray-300">📧 xyraofficialsupportsup@gmail.com</li>
                        <li><a href="https://wa.me/62895325844493" target="_blank" class="text-gray-300 hover:text-ff-orange transition">📱 +62 895-3258-44493</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-700 pt-4 text-center">
                <p class="text-gray-400 text-sm">&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>
