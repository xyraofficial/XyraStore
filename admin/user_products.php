<?php
require_once '../config.php';
require_once '../db.php';

check_admin();

$message = '';

// Handle approve/reject
if (isset($_GET['action']) && isset($_GET['id'])) {
    $product_id = (int)$_GET['id'];
    $action = $_GET['action'];
    $admin_notes = isset($_GET['notes']) ? sanitize_input($_GET['notes']) : '';
    
    if ($action === 'approve') {
        $stmt = $pdo->prepare("UPDATE user_products SET status = 'approved', admin_notes = ? WHERE id = ?");
        if ($stmt->execute([$admin_notes, $product_id])) {
            $message = 'Akun user berhasil disetujui!';
        }
    } elseif ($action === 'reject') {
        $stmt = $pdo->prepare("UPDATE user_products SET status = 'rejected', admin_notes = ? WHERE id = ?");
        if ($stmt->execute([$admin_notes, $product_id])) {
            $message = 'Akun user berhasil ditolak!';
        }
    }
}

// Handle POST for notes
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = (int)$_POST['product_id'];
    $action = $_POST['action'];
    $admin_notes = sanitize_input($_POST['admin_notes']);
    
    if ($action === 'approve') {
        $stmt = $pdo->prepare("UPDATE user_products SET status = 'approved', admin_notes = ? WHERE id = ?");
        if ($stmt->execute([$admin_notes, $product_id])) {
            $message = 'Akun user berhasil disetujui!';
        }
    } elseif ($action === 'reject') {
        $stmt = $pdo->prepare("UPDATE user_products SET status = 'rejected', admin_notes = ? WHERE id = ?");
        if ($stmt->execute([$admin_notes, $product_id])) {
            $message = 'Akun user berhasil ditolak!';
        }
    }
}

// Get all user products
try {
    $stmt = $pdo->query("SELECT up.*, u.username, u.email FROM user_products up JOIN users u ON up.user_id = u.id ORDER BY up.created_at DESC");
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    $products = [];
    $error = 'Gagal memuat data: ' . $e->getMessage();
}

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
    <title>Kelola Akun User - <?php echo SITE_NAME; ?></title>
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
        
        function openModal(productId, title) {
            document.getElementById('modalProductId').value = productId;
            document.getElementById('modalProductTitle').textContent = title;
            document.getElementById('reviewModal').classList.remove('hidden');
        }
        
        function closeModal() {
            document.getElementById('reviewModal').classList.add('hidden');
        }
        
        function setAction(action) {
            document.getElementById('modalAction').value = action;
            document.getElementById('reviewForm').submit();
        }
    </script>
</head>
<body class="bg-ff-gray">
    <?php $page_title = 'Kelola Akun User'; include '../admin_nav.php'; ?>
    
    <div class="container mx-auto px-4 py-8">
        <h2 class="text-2xl md:text-3xl font-bold text-ff-dark mb-8">Kelola Akun yang Dijual User</h2>
        
        <?php if ($message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <!-- Statistics -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-xl shadow-lg p-4 md:p-6">
                <div class="text-2xl md:text-3xl font-bold text-yellow-600">
                    <?php echo count(array_filter($products, fn($p) => $p['status'] == 'pending')); ?>
                </div>
                <div class="text-gray-600 text-sm">Pending Review</div>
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
        
        <?php if (empty($products)): ?>
            <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                <p class="text-gray-600 text-lg">Belum ada akun yang diajukan oleh user.</p>
            </div>
        <?php else: ?>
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
                            <div class="mb-2">
                                <span class="text-xs text-gray-500">Penjual:</span>
                                <div class="font-bold text-ff-blue"><?php echo htmlspecialchars($product['username']); ?></div>
                            </div>
                            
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
                            
                            <?php if ($product['status'] == 'pending'): ?>
                                <button onclick="openModal(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars($product['title']); ?>')"
                                        class="w-full bg-ff-blue hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-bold transition mb-2">
                                    Review Akun
                                </button>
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
    
    <!-- Review Modal -->
    <div id="reviewModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6">
            <h3 class="text-xl font-bold text-ff-dark mb-4">Review Akun</h3>
            <p class="text-gray-600 mb-4" id="modalProductTitle"></p>
            
            <form id="reviewForm" method="POST" action="">
                <input type="hidden" name="product_id" id="modalProductId">
                <input type="hidden" name="action" id="modalAction">
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Catatan Admin</label>
                    <textarea name="admin_notes" rows="3" 
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange"
                              placeholder="Berikan catatan untuk user (opsional)"></textarea>
                </div>
                
                <div class="flex space-x-3">
                    <button type="button" onclick="setAction('approve')"
                            class="flex-1 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-bold transition">
                        ✓ Setujui
                    </button>
                    <button type="button" onclick="setAction('reject')"
                            class="flex-1 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-bold transition">
                        ✗ Tolak
                    </button>
                    <button type="button" onclick="closeModal()"
                            class="flex-1 bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-bold transition">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
