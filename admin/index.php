<?php
require_once '../config.php';
require_once '../db.php';

check_admin();

$stats = [
    'total_orders' => $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
    'pending_orders' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn(),
    'total_users' => $pdo->query("SELECT COUNT(*) FROM users WHERE is_admin = 0")->fetchColumn(),
    'total_products' => $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn(),
    'total_revenue' => $pdo->query("SELECT SUM(total_price) FROM orders WHERE status IN ('approved', 'completed')")->fetchColumn() ?? 0
];

$recent_orders = $pdo->query("SELECT o.*, u.username, p.title FROM orders o JOIN users u ON o.user_id = u.id JOIN products p ON o.product_id = p.id ORDER BY o.created_at DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo SITE_NAME; ?></title>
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
    <?php $page_title = 'Admin Dashboard'; include '../admin_nav.php'; ?>
    
    <div class="container mx-auto px-4 py-8">
        <h2 class="text-3xl font-bold text-ff-dark mb-8">Dashboard Admin</h2>
        
        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="text-3xl font-bold text-ff-orange"><?php echo $stats['total_orders']; ?></div>
                <div class="text-gray-600">Total Pesanan</div>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="text-3xl font-bold text-yellow-600"><?php echo $stats['pending_orders']; ?></div>
                <div class="text-gray-600">Pending</div>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="text-3xl font-bold text-blue-600"><?php echo $stats['total_users']; ?></div>
                <div class="text-gray-600">Total Users</div>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="text-3xl font-bold text-green-600"><?php echo $stats['total_products']; ?></div>
                <div class="text-gray-600">Produk</div>
            </div>
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="text-xl font-bold text-ff-green"><?php echo format_idr($stats['total_revenue']); ?></div>
                <div class="text-gray-600">Total Pendapatan</div>
            </div>
        </div>
        
        <!-- Recent Orders -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="bg-ff-blue text-white px-6 py-4 flex justify-between items-center">
                <h3 class="text-xl font-bold">Pesanan Terbaru</h3>
                <a href="orders.php" class="text-sm hover:text-ff-orange transition">Lihat Semua →</a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($recent_orders as $order): ?>
                            <tr>
                                <td class="px-6 py-4 text-sm">#<?php echo $order['id']; ?></td>
                                <td class="px-6 py-4"><?php echo htmlspecialchars($order['username']); ?></td>
                                <td class="px-6 py-4"><?php echo htmlspecialchars($order['title']); ?></td>
                                <td class="px-6 py-4 font-bold text-ff-orange"><?php echo format_idr($order['total_price']); ?></td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold 
                                        <?php echo $order['status'] == 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                                   ($order['status'] == 'approved' ? 'bg-green-100 text-green-800' : 
                                                   ($order['status'] == 'rejected' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800')); ?>">
                                        <?php echo strtoupper($order['status']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="order_detail.php?id=<?php echo $order['id']; ?>" 
                                       class="text-ff-orange hover:text-orange-600 font-medium text-sm">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
