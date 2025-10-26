<?php
require_once 'config.php';
require_once 'db.php';

check_auth();

$error = '';
$success = '';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$product_id = (int)$_GET['id'];
$source = isset($_GET['source']) ? $_GET['source'] : 'admin';

// Get product from appropriate table
if ($source === 'user') {
    try {
        $stmt = $pdo->prepare("SELECT * FROM user_products WHERE id = ? AND status = 'approved'");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();
    } catch (PDOException $e) {
        $product = false;
    }
} else {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND status = 'available'");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
}

if (!$product) {
    header('Location: index.php');
    exit();
}

$stmt = $pdo->query("SELECT * FROM payment_settings WHERE is_active = 1");
$payment_methods = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = $_POST['payment_method'];
    $notes = sanitize_input($_POST['notes']);
    
    $payment_proof = '';
    if (isset($_FILES['payment_proof']) && $_FILES['payment_proof']['error'] === 0) {
        $file = $_FILES['payment_proof'];
        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($file_ext, $allowed) && $file['size'] <= MAX_FILE_SIZE) {
            $new_filename = uniqid() . '_' . time() . '.' . $file_ext;
            $upload_path = UPLOAD_DIR . $new_filename;
            
            if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                $payment_proof = $upload_path;
            }
        }
    }
    
    // For user_products, we need to handle differently
    if ($source === 'user') {
        // Create order with product_source = 'user'
        try {
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, product_id, product_source, total_price, status, payment_method, payment_proof, notes, account_details) VALUES (?, ?, 'user', ?, 'pending', ?, ?, ?, ?)");
        } catch (PDOException $e) {
            // Fallback if product_source column doesn't exist yet
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, product_id, total_price, status, payment_method, payment_proof, notes, account_details) VALUES (?, ?, ?, 'pending', ?, ?, ?, ?)");
        }
        
        // Pre-fill account_details from user_product (will be revealed when approved)
        $account_details = "Email: " . $product['account_email'] . "\nPassword: " . $product['account_password'];
        
        try {
            if (isset($e)) {
                // Fallback query without product_source
                if ($stmt->execute([$_SESSION['user_id'], $product_id, $product['price'], $payment_method, $payment_proof, $notes, $account_details])) {
                    $success = true;
                }
            } else {
                if ($stmt->execute([$_SESSION['user_id'], $product_id, $product['price'], $payment_method, $payment_proof, $notes, $account_details])) {
                    $success = true;
                }
            }
            
            if (isset($success)) {
                // Mark user_product as reserved (not sold yet, in case payment is rejected)
                $stmt = $pdo->prepare("UPDATE user_products SET status = 'sold' WHERE id = ?");
                $stmt->execute([$product_id]);
                
                header('Location: dashboard.php?success=order_created');
                exit();
            }
        } catch (PDOException $e) {
            $error = 'Gagal membuat pesanan: ' . $e->getMessage();
        }
    } else {
        // Original admin product flow
        try {
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, product_id, product_source, total_price, status, payment_method, payment_proof, notes) VALUES (?, ?, 'admin', ?, 'pending', ?, ?, ?)");
        } catch (PDOException $e) {
            // Fallback if product_source column doesn't exist yet
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, product_id, total_price, status, payment_method, payment_proof, notes) VALUES (?, ?, ?, 'pending', ?, ?, ?)");
        }
        
        try {
            if (isset($e)) {
                if ($stmt->execute([$_SESSION['user_id'], $product_id, $product['price'], $payment_method, $payment_proof, $notes])) {
                    $success = true;
                }
            } else {
                if ($stmt->execute([$_SESSION['user_id'], $product_id, $product['price'], $payment_method, $payment_proof, $notes])) {
                    $success = true;
                }
            }
            
            if (isset($success)) {
                $stmt = $pdo->prepare("UPDATE products SET status = 'reserved' WHERE id = ?");
                $stmt->execute([$product_id]);
                
                header('Location: dashboard.php?success=order_created');
                exit();
            }
        } catch (PDOException $e) {
            $error = 'Gagal membuat pesanan: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - <?php echo SITE_NAME; ?></title>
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
            <h2 class="text-3xl font-bold text-ff-dark mb-8">Checkout Pesanan</h2>
            
            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <div class="grid md:grid-cols-2 gap-6">
                <!-- Product Info -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-ff-dark mb-4">Detail Produk</h3>
                    <div class="bg-gradient-to-r from-ff-orange to-orange-600 text-white rounded-lg p-6 mb-4 text-center">
                        <div class="text-4xl font-bold">LV <?php echo $product['level']; ?></div>
                        <div class="text-lg mt-2"><?php echo $product['rank_tier']; ?></div>
                    </div>
                    
                    <h4 class="font-bold text-lg mb-2"><?php echo htmlspecialchars($product['title']); ?></h4>
                    <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($product['description']); ?></p>
                    
                    <div class="space-y-2 mb-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">💎 Diamonds:</span>
                            <span class="font-bold"><?php echo number_format($product['diamonds']); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">👕 Skins:</span>
                            <span class="font-bold"><?php echo $product['skins']; ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Karakter:</span>
                            <span class="font-bold text-sm"><?php echo htmlspecialchars($product['characters']); ?></span>
                        </div>
                    </div>
                    
                    <div class="border-t pt-4">
                        <div class="flex justify-between items-center">
                            <span class="text-xl font-bold">Total:</span>
                            <span class="text-2xl font-bold text-ff-orange"><?php echo format_idr($product['price']); ?></span>
                        </div>
                    </div>
                </div>
                
                <!-- Payment Form -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-ff-dark mb-4">Metode Pembayaran</h3>
                    
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-4">
                            <label class="block text-ff-dark font-medium mb-2">Pilih Metode Pembayaran</label>
                            <div class="space-y-3">
                                <?php foreach ($payment_methods as $method): ?>
                                    <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-ff-orange transition">
                                        <input type="radio" name="payment_method" value="<?php echo $method['payment_method']; ?>" required class="w-5 h-5 text-ff-orange focus:ring-ff-orange" onchange="showPaymentInfo(this.value)">
                                        <div class="ml-4 flex items-center space-x-3 flex-1">
                                            <?php if ($method['payment_method'] == 'DANA'): ?>
                                                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white font-bold shadow-lg">D</div>
                                            <?php elseif ($method['payment_method'] == 'OVO'): ?>
                                                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center text-white font-bold shadow-lg">O</div>
                                            <?php elseif ($method['payment_method'] == 'SeaBank'): ?>
                                                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-600 to-blue-700 flex items-center justify-center text-white font-bold text-sm shadow-lg">SB</div>
                                            <?php endif; ?>
                                            <span class="font-bold text-ff-dark"><?php echo $method['payment_method']; ?></span>
                                        </div>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <div id="payment_info" class="mb-4 hidden">
                            <div class="bg-ff-gray p-4 rounded-lg">
                                <h4 class="font-bold mb-2">Informasi Pembayaran</h4>
                                <div id="payment_details"></div>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-ff-dark font-medium mb-2">Upload Bukti Pembayaran</label>
                            <input type="file" name="payment_proof" accept="image/*" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                            <p class="text-sm text-gray-600 mt-1">Format: JPG, PNG, GIF (Max 5MB)</p>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-ff-dark font-medium mb-2">Catatan (Opsional)</label>
                            <textarea name="notes" rows="3" 
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange"
                                      placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                        </div>
                        
                        <button type="submit" 
                                class="w-full bg-ff-orange hover:bg-orange-600 text-white font-bold py-3 px-4 rounded-lg transition duration-200 transform hover:scale-105">
                            Konfirmasi Pesanan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        const paymentMethods = <?php echo json_encode($payment_methods); ?>;
        const paymentInfo = document.getElementById('payment_info');
        const paymentDetails = document.getElementById('payment_details');
        
        function showPaymentInfo(value) {
            const selected = paymentMethods.find(m => m.payment_method === value);
            
            if (selected) {
                paymentInfo.classList.remove('hidden');
                paymentDetails.innerHTML = `
                    <p class="mb-2"><strong>Nama Akun:</strong> ${selected.account_name}</p>
                    <p class="mb-2"><strong>Nomor/Rekening:</strong> ${selected.account_number}</p>
                    <p class="mb-2"><strong>Jumlah Transfer:</strong> <span class="text-ff-orange font-bold"><?php echo format_idr($product['price']); ?></span></p>
                    <div class="bg-yellow-50 border border-yellow-200 rounded p-3 mt-3">
                        <p class="text-sm text-yellow-800">${selected.instructions}</p>
                    </div>
                `;
            } else {
                paymentInfo.classList.add('hidden');
            }
        }
    </script>
</body>
</html>
