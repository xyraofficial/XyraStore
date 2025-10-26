<?php
require_once '../config.php';
require_once '../db.php';

check_admin();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = $_POST['payment_method'];
    $account_number = sanitize_input($_POST['account_number']);
    $account_name = sanitize_input($_POST['account_name']);
    $instructions = sanitize_input($_POST['instructions']);
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    $stmt = $pdo->prepare("UPDATE payment_settings SET account_number = ?, account_name = ?, instructions = ?, is_active = ? WHERE payment_method = ?");
    
    if ($stmt->execute([$account_number, $account_name, $instructions, $is_active, $payment_method])) {
        $message = 'Pengaturan pembayaran berhasil diperbarui!';
    }
}

$stmt = $pdo->query("SELECT * FROM payment_settings ORDER BY payment_method");
$payment_settings = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Payment - <?php echo SITE_NAME; ?></title>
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
    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-ff-blue to-gray-900 shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-3">
                <div class="flex items-center space-x-2">
                    <h1 class="text-xl md:text-2xl font-bold text-ff-orange">🔥 Admin Panel</h1>
                    <span class="hidden sm:inline-block bg-gradient-to-r from-ff-orange to-yellow-500 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow-lg">ADMIN</span>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-2">
                    <a href="index.php" class="text-white hover:text-ff-orange transition text-sm">Dashboard</a>
                    <a href="orders.php" class="text-white hover:text-ff-orange transition text-sm">Pesanan</a>
                    <a href="users.php" class="text-white hover:text-ff-orange transition text-sm">Users</a>
                    <a href="payment_settings.php" class="text-ff-orange font-bold text-sm">Payment</a>
                    <a href="messages.php" class="text-white hover:text-ff-orange transition text-sm">Pesan</a>
                    <a href="../index.php" class="text-white hover:text-ff-orange transition text-sm">Beranda</a>
                    <a href="../logout.php" class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg transition text-sm">Logout</a>
                </div>
                
                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden pb-3">
            <div class="container mx-auto px-4 space-y-1">
                <a href="index.php" class="block text-white hover:text-ff-orange transition py-2 text-sm">Dashboard</a>
                <a href="orders.php" class="block text-white hover:text-ff-orange transition py-2 text-sm">Pesanan</a>
                <a href="users.php" class="block text-white hover:text-ff-orange transition py-2 text-sm">Users</a>
                <a href="payment_settings.php" class="block text-ff-orange font-bold py-2 text-sm">Payment</a>
                <a href="messages.php" class="block text-white hover:text-ff-orange transition py-2 text-sm">Pesan</a>
                <a href="../index.php" class="block text-white hover:text-ff-orange transition py-2 text-sm">Beranda</a>
                <a href="../logout.php" class="block bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg transition mt-2 text-center text-sm">Logout</a>
            </div>
        </div>
    </nav>
    
    <div class="container mx-auto px-3 py-4 md:px-4 md:py-6">
        <h2 class="text-xl md:text-2xl font-bold text-ff-dark mb-4">Pengaturan Payment Gateway</h2>
        
        <?php if ($message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-3 py-2 rounded-lg mb-4 text-sm">
                ✅ <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div class="grid grid-cols-1 gap-4">
            <?php foreach ($payment_settings as $setting): ?>
                <div class="bg-white rounded-lg shadow-lg p-4 border-2 <?php 
                    if ($setting['payment_method'] == 'DANA') echo 'border-blue-400';
                    elseif ($setting['payment_method'] == 'OVO') echo 'border-purple-400';
                    elseif ($setting['payment_method'] == 'SeaBank') echo 'border-blue-600';
                    else echo 'border-gray-200';
                ?>">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center space-x-2">
                            <?php if ($setting['payment_method'] == 'DANA'): ?>
                                <img src="https://i.ibb.co.com/bjCfdPT8/Logo-DANA-Koleksilogo-com.png" 
                                     alt="DANA" class="w-8 h-8 object-contain rounded">
                            <?php elseif ($setting['payment_method'] == 'OVO'): ?>
                                <img src="https://i.ibb.co.com/7NCrdd8R/images.jpg" 
                                     alt="OVO" class="w-8 h-8 object-contain rounded">
                            <?php elseif ($setting['payment_method'] == 'SeaBank'): ?>
                                <img src="https://i.ibb.co.com/d4v2jTQG/GKL22-Sea-Bank-koleksilogo-com.jpg" 
                                     alt="SeaBank" class="w-8 h-8 object-contain rounded">
                            <?php endif; ?>
                            <h3 class="text-base md:text-lg font-bold text-ff-dark"><?php echo $setting['payment_method']; ?></h3>
                        </div>
                        <span class="px-2 py-1 rounded-full text-xs font-semibold whitespace-nowrap <?php echo $setting['is_active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                            <?php echo $setting['is_active'] ? 'AKTIF' : 'NONAKTIF'; ?>
                        </span>
                    </div>
                    
                    <form method="POST" action="" class="space-y-2">
                        <input type="hidden" name="payment_method" value="<?php echo $setting['payment_method']; ?>">
                        
                        <div>
                            <label class="block text-gray-700 font-medium mb-1 text-xs">Nomor/Rekening</label>
                            <input type="text" name="account_number" value="<?php echo htmlspecialchars($setting['account_number']); ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange text-sm">
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-medium mb-1 text-xs">Nama Akun</label>
                            <input type="text" name="account_name" value="<?php echo htmlspecialchars($setting['account_name']); ?>" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange text-sm">
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 font-medium mb-1 text-xs">Instruksi Pembayaran</label>
                            <textarea name="instructions" rows="2" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange text-xs"><?php echo htmlspecialchars($setting['instructions']); ?></textarea>
                        </div>
                        
                        <div>
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" <?php echo $setting['is_active'] ? 'checked' : ''; ?>
                                       class="w-4 h-4 text-ff-orange focus:ring-ff-orange border-gray-300 rounded">
                                <span class="ml-2 text-gray-700 font-medium text-xs">Aktifkan metode pembayaran ini</span>
                            </label>
                        </div>
                        
                        <button type="submit" 
                                class="w-full bg-ff-orange hover:bg-orange-600 text-white font-bold py-2 px-4 rounded-lg transition text-sm">
                            Simpan Perubahan
                        </button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>
</body>
</html>
