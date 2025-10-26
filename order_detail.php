<?php
require_once 'config.php';
require_once 'db.php';

check_auth();

if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit();
}

$order_id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT o.*, p.title, p.level, p.rank_tier, p.description, p.diamonds, p.skins, p.characters FROM orders o JOIN products p ON o.product_id = p.id WHERE o.id = ? AND o.user_id = ?");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: dashboard.php');
    exit();
}

$status_info = [
    'pending' => ['color' => 'yellow', 'text' => 'Menunggu Konfirmasi', 'icon' => '⏳'],
    'approved' => ['color' => 'green', 'text' => 'Disetujui', 'icon' => '✓'],
    'rejected' => ['color' => 'red', 'text' => 'Ditolak', 'icon' => '✗'],
    'completed' => ['color' => 'blue', 'text' => 'Selesai', 'icon' => '✓']
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan #<?php echo $order['id']; ?> - <?php echo SITE_NAME; ?></title>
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
                <a href="dashboard.php" class="text-ff-orange hover:text-orange-600">← Kembali ke Dashboard</a>
            </div>
            
            <h2 class="text-3xl font-bold text-ff-dark mb-8">Detail Pesanan #<?php echo $order['id']; ?></h2>
            
            <!-- Status Card -->
            <div class="bg-<?php echo $status_info[$order['status']]['color']; ?>-100 border border-<?php echo $status_info[$order['status']]['color']; ?>-400 rounded-xl p-6 mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-<?php echo $status_info[$order['status']]['color']; ?>-800 text-lg font-bold">
                            <?php echo $status_info[$order['status']]['icon']; ?> Status: <?php echo $status_info[$order['status']]['text']; ?>
                        </div>
                        <div class="text-<?php echo $status_info[$order['status']]['color']; ?>-700 text-sm mt-1">
                            Tanggal: <?php echo date('d F Y, H:i', strtotime($order['created_at'])); ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="grid md:grid-cols-2 gap-6">
                <!-- Product Info -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-ff-dark mb-4">Informasi Produk</h3>
                    <div class="bg-gradient-to-r from-ff-orange to-orange-600 text-white rounded-lg p-6 mb-4 text-center">
                        <div class="text-4xl font-bold">LV <?php echo $order['level']; ?></div>
                        <div class="text-lg mt-2"><?php echo $order['rank_tier']; ?></div>
                    </div>
                    
                    <h4 class="font-bold text-lg mb-2"><?php echo htmlspecialchars($order['title']); ?></h4>
                    <p class="text-gray-600 mb-4 text-sm"><?php echo htmlspecialchars($order['description']); ?></p>
                    
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">💎 Diamonds:</span>
                            <span class="font-bold"><?php echo number_format($order['diamonds']); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">👕 Skins:</span>
                            <span class="font-bold"><?php echo $order['skins']; ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Karakter:</span>
                            <span class="font-bold text-sm"><?php echo htmlspecialchars($order['characters']); ?></span>
                        </div>
                    </div>
                </div>
                
                <!-- Payment Info -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-ff-dark mb-4">Informasi Pembayaran</h3>
                    
                    <div class="space-y-3 mb-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Metode:</span>
                            <span class="font-bold"><?php echo $order['payment_method']; ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total:</span>
                            <span class="font-bold text-ff-orange text-xl"><?php echo format_idr($order['total_price']); ?></span>
                        </div>
                    </div>
                    
                    <?php if ($order['payment_proof']): ?>
                        <div class="mb-4">
                            <label class="block text-gray-600 font-medium mb-2">Bukti Pembayaran:</label>
                            <img src="<?php echo $order['payment_proof']; ?>" alt="Bukti Pembayaran" class="w-full rounded-lg border">
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($order['notes']): ?>
                        <div class="mb-4">
                            <label class="block text-gray-600 font-medium mb-2">Catatan:</label>
                            <p class="bg-ff-gray p-3 rounded"><?php echo htmlspecialchars($order['notes']); ?></p>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($order['admin_notes']): ?>
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <label class="block text-blue-800 font-medium mb-2">Catatan Admin:</label>
                            <p class="text-blue-700"><?php echo htmlspecialchars($order['admin_notes']); ?></p>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (($order['status'] == 'approved' || $order['status'] == 'completed') && $order['account_details']): ?>
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mt-4">
                            <label class="block text-green-800 font-bold mb-2">🎮 Detail Akun:</label>
                            <pre class="text-green-700 whitespace-pre-wrap break-words text-sm"><?php echo htmlspecialchars($order['account_details']); ?></pre>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
