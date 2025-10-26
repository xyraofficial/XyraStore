<?php
require_once '../config.php';
require_once '../db.php';

check_admin();

if (!isset($_GET['id'])) {
    header('Location: orders.php');
    exit();
}

$order_id = (int)$_GET['id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $admin_notes = sanitize_input($_POST['admin_notes']);
    $account_details = sanitize_input($_POST['account_details'] ?? '');
    
    if ($action === 'approve') {
        $stmt = $pdo->prepare("UPDATE orders SET status = 'approved', admin_notes = ?, account_details = ? WHERE id = ?");
        $stmt->execute([$admin_notes, $account_details, $order_id]);
        
        $stmt = $pdo->prepare("SELECT product_id FROM orders WHERE id = ?");
        $stmt->execute([$order_id]);
        $product_id = $stmt->fetchColumn();
        
        $stmt = $pdo->prepare("UPDATE products SET status = 'sold' WHERE id = ?");
        $stmt->execute([$product_id]);
        
        $message = 'Pesanan berhasil disetujui!';
    } else if ($action === 'reject') {
        $stmt = $pdo->prepare("UPDATE orders SET status = 'rejected', admin_notes = ? WHERE id = ?");
        $stmt->execute([$admin_notes, $order_id]);
        
        $stmt = $pdo->prepare("SELECT product_id FROM orders WHERE id = ?");
        $stmt->execute([$order_id]);
        $product_id = $stmt->fetchColumn();
        
        $stmt = $pdo->prepare("UPDATE products SET status = 'available' WHERE id = ?");
        $stmt->execute([$product_id]);
        
        $message = 'Pesanan berhasil ditolak!';
    } else if ($action === 'complete') {
        $stmt = $pdo->prepare("UPDATE orders SET status = 'completed', admin_notes = ? WHERE id = ?");
        $stmt->execute([$admin_notes, $order_id]);
        
        $message = 'Pesanan berhasil diselesaikan!';
    }
}

$stmt = $pdo->prepare("SELECT o.*, u.username, u.email, u.phone, u.full_name, p.title, p.level, p.rank_tier, p.description, p.diamonds, p.skins, p.characters FROM orders o JOIN users u ON o.user_id = u.id JOIN products p ON o.product_id = p.id WHERE o.id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: orders.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan #<?php echo $order['id']; ?> - Admin</title>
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
    <?php $page_title = 'Detail Pesanan'; include '../admin_nav.php'; ?>
    
    <div class="container mx-auto px-4 py-8">
        <div class="mb-6">
            <a href="orders.php" class="text-ff-orange hover:text-orange-600">← Kembali ke Daftar Pesanan</a>
        </div>
        
        <h2 class="text-3xl font-bold text-ff-dark mb-8">Detail Pesanan #<?php echo $order['id']; ?></h2>
        
        <?php if ($message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <div class="grid md:grid-cols-3 gap-6">
            <!-- User Info -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-ff-dark mb-4">Informasi Pembeli</h3>
                <div class="space-y-2">
                    <div>
                        <span class="text-gray-600">Username:</span>
                        <div class="font-bold"><?php echo htmlspecialchars($order['username']); ?></div>
                    </div>
                    <div>
                        <span class="text-gray-600">Nama Lengkap:</span>
                        <div class="font-bold"><?php echo htmlspecialchars($order['full_name']); ?></div>
                    </div>
                    <div>
                        <span class="text-gray-600">Email:</span>
                        <div class="font-bold"><?php echo htmlspecialchars($order['email']); ?></div>
                    </div>
                    <div>
                        <span class="text-gray-600">Telepon:</span>
                        <div class="font-bold"><?php echo htmlspecialchars($order['phone']); ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Product Info -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-ff-dark mb-4">Informasi Produk</h3>
                <div class="bg-gradient-to-r from-ff-orange to-orange-600 text-white rounded-lg p-4 mb-3 text-center">
                    <div class="text-3xl font-bold">LV <?php echo $order['level']; ?></div>
                    <div class="text-sm mt-1"><?php echo $order['rank_tier']; ?></div>
                </div>
                
                <h4 class="font-bold mb-2"><?php echo htmlspecialchars($order['title']); ?></h4>
                <p class="text-gray-600 mb-3 text-sm"><?php echo htmlspecialchars($order['description']); ?></p>
                
                <div class="space-y-1 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">💎 Diamonds:</span>
                        <span class="font-bold"><?php echo number_format($order['diamonds']); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">👕 Skins:</span>
                        <span class="font-bold"><?php echo $order['skins']; ?></span>
                    </div>
                </div>
            </div>
            
            <!-- Payment Info -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-ff-dark mb-4">Pembayaran</h3>
                <div class="space-y-2 mb-4">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Metode:</span>
                        <span class="font-bold"><?php echo $order['payment_method']; ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Total:</span>
                        <span class="font-bold text-ff-orange text-xl"><?php echo format_idr($order['total_price']); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Status:</span>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold 
                            <?php echo $order['status'] == 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                       ($order['status'] == 'approved' ? 'bg-green-100 text-green-800' : 
                                       ($order['status'] == 'rejected' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800')); ?>">
                            <?php echo strtoupper($order['status']); ?>
                        </span>
                    </div>
                </div>
                
                <?php if ($order['payment_proof']): ?>
                    <div>
                        <label class="block text-gray-600 font-medium mb-2">Bukti Pembayaran:</label>
                        <img src="../<?php echo $order['payment_proof']; ?>" alt="Bukti Pembayaran" class="w-full rounded-lg border">
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Notes Section -->
        <div class="grid md:grid-cols-2 gap-6 mt-6">
            <?php if ($order['notes']): ?>
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-bold text-ff-dark mb-2">Catatan Pembeli</h3>
                    <p class="text-gray-700"><?php echo htmlspecialchars($order['notes']); ?></p>
                </div>
            <?php endif; ?>
            
            <?php if ($order['admin_notes']): ?>
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                    <h3 class="text-lg font-bold text-blue-800 mb-2">Catatan Admin</h3>
                    <p class="text-blue-700"><?php echo htmlspecialchars($order['admin_notes']); ?></p>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Admin Actions -->
        <div class="bg-white rounded-xl shadow-lg p-6 mt-6">
            <h3 class="text-xl font-bold text-ff-dark mb-4">Kelola Pesanan</h3>
            
            <form method="POST" action="">
                <div class="mb-4">
                    <label class="block text-ff-dark font-medium mb-2">Catatan Admin</label>
                    <textarea name="admin_notes" rows="3" 
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange"
                              placeholder="Tambahkan catatan untuk pembeli..."><?php echo htmlspecialchars($order['admin_notes'] ?? ''); ?></textarea>
                </div>
                
                <?php if ($order['status'] == 'pending' || $order['status'] == 'approved'): ?>
                    <div class="mb-4">
                        <label class="block text-ff-dark font-medium mb-2">Detail Akun (Email & Password)</label>
                        <textarea name="account_details" rows="4" 
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange"
                                  placeholder="Email: example@gmail.com&#10;Password: yourpassword123&#10;&#10;Silakan login dan ubah password setelah menerima akun."><?php echo htmlspecialchars($order['account_details'] ?? ''); ?></textarea>
                    </div>
                <?php endif; ?>
                
                <div class="flex space-x-4">
                    <?php if ($order['status'] == 'pending'): ?>
                        <button type="submit" name="action" value="approve" 
                                class="bg-ff-green hover:bg-green-600 text-white px-6 py-3 rounded-lg font-bold transition">
                            ✓ Setujui Pesanan
                        </button>
                        <button type="submit" name="action" value="reject" 
                                class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-bold transition">
                            ✗ Tolak Pesanan
                        </button>
                    <?php elseif ($order['status'] == 'approved'): ?>
                        <button type="submit" name="action" value="complete" 
                                class="bg-ff-blue hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-bold transition">
                            ✓ Tandai Selesai
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
