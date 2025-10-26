<?php
require_once '../config.php';
require_once '../db.php';

check_admin();

$stmt = $pdo->query("SELECT o.*, u.username, u.email, p.title FROM orders o JOIN users u ON o.user_id = u.id JOIN products p ON o.product_id = p.id ORDER BY o.created_at DESC");
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - <?php echo SITE_NAME; ?></title>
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
    <?php $page_title = 'Kelola Pesanan'; include '../admin_nav.php'; ?>
    
    <div class="container mx-auto px-4 py-8">
        <h2 class="text-3xl font-bold text-ff-dark mb-8">Kelola Pesanan</h2>
        
        <!-- Orders Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-ff-blue text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Produk</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Metode</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($orders as $order): ?>
                            <tr class="hover:bg-ff-gray">
                                <td class="px-6 py-4 text-sm font-bold">#<?php echo $order['id']; ?></td>
                                <td class="px-6 py-4">
                                    <div class="font-medium"><?php echo htmlspecialchars($order['username']); ?></div>
                                    <div class="text-sm text-gray-500"><?php echo htmlspecialchars($order['email']); ?></div>
                                </td>
                                <td class="px-6 py-4"><?php echo htmlspecialchars($order['title']); ?></td>
                                <td class="px-6 py-4 font-bold text-ff-orange"><?php echo format_idr($order['total_price']); ?></td>
                                <td class="px-6 py-4"><?php echo $order['payment_method']; ?></td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold 
                                        <?php echo $order['status'] == 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                                   ($order['status'] == 'approved' ? 'bg-green-100 text-green-800' : 
                                                   ($order['status'] == 'rejected' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800')); ?>">
                                        <?php echo strtoupper($order['status']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="order_detail.php?id=<?php echo $order['id']; ?>" 
                                       class="bg-ff-orange hover:bg-orange-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                                        Kelola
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
