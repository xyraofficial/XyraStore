<?php
require_once 'config.php';
require_once 'db.php';

check_auth();

// Check if user is verified
$stmt = $pdo->prepare("SELECT is_verified FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user || !$user['is_verified']) {
    $not_verified = true;
} else {
    $not_verified = false;
}

$message = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$not_verified) {
    $title = sanitize_input($_POST['title']);
    $description = sanitize_input($_POST['description']);
    $level = (int)$_POST['level'];
    $rank_tier = sanitize_input($_POST['rank_tier']);
    $diamonds = (int)$_POST['diamonds'];
    $skins = (int)$_POST['skins'];
    $characters = sanitize_input($_POST['characters']);
    $price = (float)$_POST['price'];
    $account_email = sanitize_input($_POST['account_email']);
    $account_password = sanitize_input($_POST['account_password']);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO user_products (user_id, title, description, level, rank_tier, diamonds, skins, characters, price, account_email, account_password, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
        if ($stmt->execute([$_SESSION['user_id'], $title, $description, $level, $rank_tier, $diamonds, $skins, $characters, $price, $account_email, $account_password])) {
            $message = 'Akun berhasil diajukan! Silakan tunggu persetujuan admin.';
        }
    } catch (PDOException $e) {
        $error = 'Gagal mengajukan akun: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jual Akun - <?php echo SITE_NAME; ?></title>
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
        <div class="max-w-4xl mx-auto">
            <div class="mb-6">
                <a href="my_sales.php" class="text-ff-orange hover:text-orange-600">← Kembali ke Akun Saya</a>
            </div>
            
            <h2 class="text-2xl md:text-3xl font-bold text-ff-dark mb-8">Jual Akun Free Fire</h2>
            
            <?php if ($not_verified): ?>
                <div class="bg-yellow-100 border border-yellow-400 text-yellow-800 px-6 py-4 rounded-xl mb-6">
                    <h3 class="font-bold text-lg mb-2">⚠️ Akun Belum Terverifikasi</h3>
                    <p class="mb-2">Maaf, hanya user terverifikasi yang dapat menjual akun Free Fire.</p>
                    <p class="text-sm">Silakan hubungi admin untuk mendapatkan verifikasi akun Anda.</p>
                </div>
            <?php else: ?>
                <?php if ($message): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <div class="bg-white rounded-xl shadow-lg p-6 md:p-8">
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                        <p class="text-blue-800 text-sm">
                            <strong>📝 Catatan:</strong> Pastikan semua informasi yang Anda masukkan akurat. 
                            Akun Anda akan direview oleh admin sebelum dipublikasikan.
                        </p>
                    </div>
                    
                    <form method="POST" action="">
                        <div class="grid md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Judul Akun *</label>
                                <input type="text" name="title" required 
                                       placeholder="Contoh: Akun FF Level 70 Heroic"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Rank Tier *</label>
                                <input type="text" name="rank_tier" required 
                                       placeholder="Heroic, Grand Master, dll"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-medium mb-2">Deskripsi *</label>
                            <textarea name="description" rows="3" required
                                      placeholder="Jelaskan detail akun Anda..."
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange"></textarea>
                        </div>
                        
                        <div class="grid md:grid-cols-4 gap-4 mb-4">
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Level *</label>
                                <input type="number" name="level" required min="1"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Diamonds *</label>
                                <input type="number" name="diamonds" required min="0"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Skins *</label>
                                <input type="number" name="skins" required min="0"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Harga (Rp) *</label>
                                <input type="number" name="price" required step="1000" min="10000"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-medium mb-2">Karakter (pisahkan dengan koma) *</label>
                            <input type="text" name="characters" required 
                                   placeholder="Chrono, K, Alok, Skyler"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                        </div>
                        
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                            <h4 class="font-bold text-yellow-800 mb-2">🔐 Detail Akun (Rahasia)</h4>
                            <p class="text-yellow-700 text-sm mb-3">Informasi ini akan dirahasiakan dan hanya diberikan kepada pembeli setelah transaksi selesai.</p>
                            
                            <div class="grid md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">Email Akun FF *</label>
                                    <input type="email" name="account_email" required
                                           placeholder="email@example.com"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                                </div>
                                
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">Password Akun FF *</label>
                                    <input type="text" name="account_password" required
                                           placeholder="Password akun"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex space-x-3">
                            <button type="submit" class="bg-ff-orange hover:bg-orange-600 text-white px-8 py-3 rounded-lg font-bold transition transform hover:scale-105">
                                🚀 Ajukan Akun
                            </button>
                            <a href="my_sales.php" class="bg-gray-500 hover:bg-gray-600 text-white px-8 py-3 rounded-lg font-bold transition">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
