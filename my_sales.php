<?php
require_once 'config.php';
require_once 'db.php';

check_auth();

// Get user's products
try {
    $stmt = $pdo->prepare("SELECT * FROM user_products WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    $products = [];
    $error = 'Gagal memuat data: ' . $e->getMessage();
}

// Check if user is verified
$stmt = $pdo->prepare("SELECT is_verified FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
$is_verified = $user && $user['is_verified'];

$status_colors = [
    'pending' => 'bg-yellow-100 text-yellow-800',
    'approved' => 'bg-green-100 text-green-800',
    'rejected' => 'bg-red-100 text-red-800',
    'sold' => 'bg-blue-100 text-blue-800'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Saya yang Dijual - <?php echo SITE_NAME; ?></title>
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
    <?php include 'user_nav.php'; ?>
    
    <div class="container mx-auto px-4 py-12">
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                <h2 class="text-2xl md:text-3xl font-bold text-ff-dark">Akun Saya yang Dijual</h2>
                <?php if ($is_verified): ?>
                    <a href="sell_account.php" class="bg-ff-orange hover:bg-orange-600 text-white px-6 py-3 rounded-lg font-bold transition transform hover:scale-105">
                        + Jual Akun Baru
                    </a>
                <?php else: ?>
                    <a href="complete_profile.php" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-lg font-bold transition transform hover:scale-105">
                        📝 Lengkapi Data untuk Verifikasi
                    </a>
                <?php endif; ?>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if (empty($products)): ?>
                <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                    <div class="text-6xl mb-4">🎮</div>
                    <h3 class="text-xl font-bold text-ff-dark mb-2">Belum Ada Akun yang Dijual</h3>
                    <p class="text-gray-600 mb-6">Mulai jual akun Free Fire Anda sekarang!</p>
                    <?php if ($is_verified): ?>
                        <a href="sell_account.php" class="inline-block bg-ff-orange hover:bg-orange-600 text-white px-8 py-3 rounded-lg font-bold transition">
                            Jual Akun Sekarang
                        </a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <!-- Statistics -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                    <div class="bg-white rounded-xl shadow-lg p-4 md:p-6">
                        <div class="text-2xl md:text-3xl font-bold text-yellow-600">
                            <?php echo count(array_filter($products, fn($p) => $p['status'] == 'pending')); ?>
                        </div>
                        <div class="text-gray-600 text-sm">Pending</div>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg p-4 md:p-6">
                        <div class="text-2xl md:text-3xl font-bold text-green-600">
                            <?php echo count(array_filter($products, fn($p) => $p['status'] == 'approved')); ?>
                        </div>
                        <div class="text-gray-600 text-sm">Disetujui</div>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg p-4 md:p-6">
                        <div class="text-2xl md:text-3xl font-bold text-blue-600">
                            <?php echo count(array_filter($products, fn($p) => $p['status'] == 'sold')); ?>
                        </div>
                        <div class="text-gray-600 text-sm">Terjual</div>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg p-4 md:p-6">
                        <div class="text-2xl md:text-3xl font-bold text-red-600">
                            <?php echo count(array_filter($products, fn($p) => $p['status'] == 'rejected')); ?>
                        </div>
                        <div class="text-gray-600 text-sm">Ditolak</div>
                    </div>
                </div>
                
                <!-- Products Grid -->
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                    <?php foreach ($products as $product): ?>
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                            <div class="bg-gradient-to-r from-ff-orange to-orange-600 h-32 md:h-40 flex items-center justify-center">
                                <div class="text-center text-white">
                                    <div class="text-4xl md:text-5xl font-bold">LV <?php echo $product['level']; ?></div>
                                    <div class="text-sm md:text-base mt-1"><?php echo $product['rank_tier']; ?></div>
                                </div>
                            </div>
                            
                            <div class="p-4 md:p-6">
                                <h4 class="text-lg font-bold text-ff-dark mb-2 line-clamp-2"><?php echo htmlspecialchars($product['title']); ?></h4>
                                <p class="text-gray-600 mb-3 text-sm line-clamp-2"><?php echo htmlspecialchars($product['description']); ?></p>
                                
                                <div class="grid grid-cols-2 gap-2 mb-3 text-sm">
                                    <div class="bg-ff-gray p-2 rounded">
                                        <span class="text-gray-600 text-xs">💎 Diamonds</span>
                                        <div class="font-bold"><?php echo number_format($product['diamonds']); ?></div>
                                    </div>
                                    <div class="bg-ff-gray p-2 rounded">
                                        <span class="text-gray-600 text-xs">👕 Skins</span>
                                        <div class="font-bold"><?php echo $product['skins']; ?></div>
                                    </div>
                                </div>
                                
                                <div class="flex justify-between items-center mb-3">
                                    <div class="text-xl font-bold text-ff-orange"><?php echo format_idr($product['price']); ?></div>
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo $status_colors[$product['status']]; ?>">
                                        <?php echo strtoupper($product['status']); ?>
                                    </span>
                                </div>
                                
                                <?php if ($product['admin_notes']): ?>
                                    <div class="bg-blue-50 border border-blue-200 rounded p-2 mb-3">
                                        <p class="text-xs text-blue-800"><strong>Catatan Admin:</strong></p>
                                        <p class="text-xs text-blue-700"><?php echo htmlspecialchars($product['admin_notes']); ?></p>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="text-xs text-gray-500">
                                    Diajukan: <?php echo date('d/m/Y H:i', strtotime($product['created_at'])); ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
