<?php
require_once '../config.php';
require_once '../db.php';

check_admin();

$message = '';
$error = '';

// Handle delete product
if (isset($_GET['delete'])) {
    $product_id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    if ($stmt->execute([$product_id])) {
        $message = 'Produk berhasil dihapus!';
    }
}

// Handle add/edit product
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize_input($_POST['title']);
    $description = sanitize_input($_POST['description']);
    $level = (int)$_POST['level'];
    $rank_tier = sanitize_input($_POST['rank_tier']);
    $diamonds = (int)$_POST['diamonds'];
    $skins = (int)$_POST['skins'];
    $characters = sanitize_input($_POST['characters']);
    $price = (float)$_POST['price'];
    $status = sanitize_input($_POST['status']);
    
    if (isset($_POST['product_id']) && $_POST['product_id']) {
        // Update existing product
        $product_id = (int)$_POST['product_id'];
        $stmt = $pdo->prepare("UPDATE products SET title = ?, description = ?, level = ?, rank_tier = ?, diamonds = ?, skins = ?, characters = ?, price = ?, status = ? WHERE id = ?");
        if ($stmt->execute([$title, $description, $level, $rank_tier, $diamonds, $skins, $characters, $price, $status, $product_id])) {
            $message = 'Produk berhasil diupdate!';
        }
    } else {
        // Add new product
        $stmt = $pdo->prepare("INSERT INTO products (title, description, level, rank_tier, diamonds, skins, characters, price, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$title, $description, $level, $rank_tier, $diamonds, $skins, $characters, $price, $status])) {
            $message = 'Produk berhasil ditambahkan!';
        }
    }
}

// Get all products
$products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll();

// Get product for editing
$edit_product = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit_product = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - <?php echo SITE_NAME; ?></title>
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
    <?php $page_title = 'Admin Panel'; include '../admin_nav.php'; ?>
    
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl md:text-3xl font-bold text-ff-dark">Kelola Produk Akun FF</h2>
            <button onclick="showAddForm()" class="bg-ff-orange hover:bg-orange-600 text-white px-4 py-2 rounded-lg transition">
                + Tambah Akun Baru
            </button>
        </div>
        
        <?php if ($message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <!-- Add/Edit Form -->
        <div id="productForm" class="<?php echo $edit_product ? '' : 'hidden'; ?> bg-white rounded-xl shadow-lg p-6 mb-8">
            <h3 class="text-xl font-bold text-ff-dark mb-4"><?php echo $edit_product ? 'Edit Produk' : 'Tambah Produk Baru'; ?></h3>
            
            <form method="POST" action="">
                <?php if ($edit_product): ?>
                    <input type="hidden" name="product_id" value="<?php echo $edit_product['id']; ?>">
                <?php endif; ?>
                
                <div class="grid md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Judul Produk</label>
                        <input type="text" name="title" required value="<?php echo $edit_product ? htmlspecialchars($edit_product['title']) : ''; ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Rank Tier</label>
                        <input type="text" name="rank_tier" required value="<?php echo $edit_product ? htmlspecialchars($edit_product['rank_tier']) : ''; ?>"
                               placeholder="Heroic, Grand Master, dll"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Deskripsi</label>
                    <textarea name="description" rows="2" required
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange"><?php echo $edit_product ? htmlspecialchars($edit_product['description']) : ''; ?></textarea>
                </div>
                
                <div class="grid md:grid-cols-4 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Level</label>
                        <input type="number" name="level" required value="<?php echo $edit_product ? $edit_product['level'] : ''; ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Diamonds</label>
                        <input type="number" name="diamonds" required value="<?php echo $edit_product ? $edit_product['diamonds'] : ''; ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Skins</label>
                        <input type="number" name="skins" required value="<?php echo $edit_product ? $edit_product['skins'] : ''; ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Harga (Rp)</label>
                        <input type="number" name="price" required step="0.01" value="<?php echo $edit_product ? $edit_product['price'] : ''; ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                    </div>
                </div>
                
                <div class="grid md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Karakter (pisahkan dengan koma)</label>
                        <input type="text" name="characters" required value="<?php echo $edit_product ? htmlspecialchars($edit_product['characters']) : ''; ?>"
                               placeholder="Chrono, K, Alok, Skyler"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Status</label>
                        <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                            <option value="available" <?php echo ($edit_product && $edit_product['status'] == 'available') ? 'selected' : ''; ?>>Available</option>
                            <option value="sold" <?php echo ($edit_product && $edit_product['status'] == 'sold') ? 'selected' : ''; ?>>Sold</option>
                            <option value="reserved" <?php echo ($edit_product && $edit_product['status'] == 'reserved') ? 'selected' : ''; ?>>Reserved</option>
                        </select>
                    </div>
                </div>
                
                <div class="flex space-x-3">
                    <button type="submit" class="bg-ff-orange hover:bg-orange-600 text-white px-6 py-2 rounded-lg font-bold transition">
                        <?php echo $edit_product ? 'Update Produk' : 'Tambah Produk'; ?>
                    </button>
                    <button type="button" onclick="hideForm()" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg font-bold transition">
                        Batal
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Products List -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($products as $product): ?>
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="bg-gradient-to-r from-ff-orange to-orange-600 h-32 flex items-center justify-center">
                        <div class="text-center text-white">
                            <div class="text-4xl font-bold">LV <?php echo $product['level']; ?></div>
                            <div class="text-sm mt-1"><?php echo $product['rank_tier']; ?></div>
                        </div>
                    </div>
                    
                    <div class="p-4">
                        <h4 class="text-lg font-bold text-ff-dark mb-2"><?php echo htmlspecialchars($product['title']); ?></h4>
                        <p class="text-gray-600 mb-3 text-sm"><?php echo htmlspecialchars($product['description']); ?></p>
                        
                        <div class="grid grid-cols-2 gap-2 mb-3 text-sm">
                            <div class="bg-ff-gray p-2 rounded">
                                <span class="text-gray-600">💎 Diamonds:</span>
                                <span class="font-bold"><?php echo number_format($product['diamonds']); ?></span>
                            </div>
                            <div class="bg-ff-gray p-2 rounded">
                                <span class="text-gray-600">👕 Skins:</span>
                                <span class="font-bold"><?php echo $product['skins']; ?></span>
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-center mb-3">
                            <div class="text-xl font-bold text-ff-orange"><?php echo format_idr($product['price']); ?></div>
                            <span class="px-2 py-1 rounded-full text-xs font-semibold 
                                <?php echo $product['status'] == 'available' ? 'bg-green-100 text-green-800' : 
                                           ($product['status'] == 'sold' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800'); ?>">
                                <?php echo strtoupper($product['status']); ?>
                            </span>
                        </div>
                        
                        <div class="flex space-x-2">
                            <a href="?edit=<?php echo $product['id']; ?>" 
                               class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-center text-sm transition">
                                Edit
                            </a>
                            <a href="?delete=<?php echo $product['id']; ?>" 
                               onclick="return confirm('Yakin hapus produk ini?')"
                               class="flex-1 bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-center text-sm transition">
                                Hapus
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <script>
    function showAddForm() {
        document.getElementById('productForm').classList.remove('hidden');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    
    function hideForm() {
        document.getElementById('productForm').classList.add('hidden');
        window.location.href = 'products.php';
    }
    </script>
</body>
</html>
