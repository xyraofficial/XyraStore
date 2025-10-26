<?php
require_once 'config.php';
require_once 'db.php';

check_auth();

$stmt = $pdo->prepare("SELECT o.*, p.title, p.level, p.rank_tier FROM orders o JOIN products p ON o.product_id = p.id WHERE o.user_id = ? ORDER BY o.created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

$status_colors = [
    'pending' => 'bg-yellow-100 text-yellow-800',
    'approved' => 'bg-green-100 text-green-800',
    'rejected' => 'bg-red-100 text-red-800',
    'completed' => 'bg-blue-100 text-blue-800'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo SITE_NAME; ?></title>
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
            <h2 class="text-3xl font-bold text-ff-dark mb-8">Dashboard Saya</h2>
            
            <?php if (isset($_SESSION['is_muted']) && $_SESSION['is_muted']): ?>
                <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-800 px-4 py-3 rounded-lg mb-6">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <p class="font-bold">⚠️ Akun Anda dalam Status Muted</p>
                            <p class="text-sm">Beberapa fitur mungkin dibatasi. Silakan hubungi admin untuk informasi lebih lanjut.</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                    Pesanan berhasil dibuat! Silakan tunggu konfirmasi admin.
                </div>
            <?php endif; ?>
            
            <!-- Order Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="text-3xl font-bold text-yellow-600">
                        <?php echo count(array_filter($orders, fn($o) => $o['status'] == 'pending')); ?>
                    </div>
                    <div class="text-gray-600">Pending</div>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="text-3xl font-bold text-green-600">
                        <?php echo count(array_filter($orders, fn($o) => $o['status'] == 'approved')); ?>
                    </div>
                    <div class="text-gray-600">Disetujui</div>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="text-3xl font-bold text-blue-600">
                        <?php echo count(array_filter($orders, fn($o) => $o['status'] == 'completed')); ?>
                    </div>
                    <div class="text-gray-600">Selesai</div>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="text-3xl font-bold text-red-600">
                        <?php echo count(array_filter($orders, fn($o) => $o['status'] == 'rejected')); ?>
                    </div>
                    <div class="text-gray-600">Ditolak</div>
                </div>
            </div>
            
            <!-- Orders Table -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="bg-ff-blue text-white px-6 py-4">
                    <h3 class="text-xl font-bold">Riwayat Pesanan</h3>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Metode</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php if (empty($orders)): ?>
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                        Belum ada pesanan. <a href="index.php" class="text-ff-orange hover:underline">Mulai belanja sekarang!</a>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td class="px-6 py-4 text-sm">#<?php echo $order['id']; ?></td>
                                        <td class="px-6 py-4">
                                            <div class="font-medium"><?php echo htmlspecialchars($order['title']); ?></div>
                                            <div class="text-sm text-gray-500">Level <?php echo $order['level']; ?> - <?php echo $order['rank_tier']; ?></div>
                                        </td>
                                        <td class="px-6 py-4 font-bold text-ff-orange"><?php echo format_idr($order['total_price']); ?></td>
                                        <td class="px-6 py-4"><?php echo $order['payment_method']; ?></td>
                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold <?php echo $status_colors[$order['status']]; ?>">
                                                <?php echo strtoupper($order['status']); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?>
                                        </td>
                                        <td class="px-6 py-4">
                                            <a href="order_detail.php?id=<?php echo $order['id']; ?>" 
                                               class="text-ff-orange hover:text-orange-600 font-medium text-sm">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
