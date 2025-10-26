<?php
require_once '../config.php';
require_once '../db.php';

check_admin();

$message = '';
$error = '';

// Get current admin data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Handle profile update
if (isset($_POST['update_profile'])) {
    $full_name = sanitize_input($_POST['full_name']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    
    // Check if email already exists (except for current user)
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $stmt->execute([$email, $_SESSION['user_id']]);
    
    if ($stmt->fetch()) {
        $error = 'Email sudah digunakan!';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, phone = ? WHERE id = ?");
            if ($stmt->execute([$full_name, $email, $phone, $_SESSION['user_id']])) {
                $message = 'Profil admin berhasil diperbarui!';
                // Refresh user data
                $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->execute([$_SESSION['user_id']]);
                $user = $stmt->fetch();
            }
        } catch (PDOException $e) {
            $error = 'Terjadi kesalahan: ' . $e->getMessage();
        }
    }
}

// Handle profile photo upload
if (isset($_POST['upload_photo'])) {
    $upload_dir = '../uploads/profiles/';
    
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] == 0) {
        $file_size = $_FILES['profile_photo']['size'];
        $tmp_path = $_FILES['profile_photo']['tmp_name'];
        
        // Validate file size first
        if ($file_size > 5242880) { // 5MB
            $error = 'Ukuran file maksimal 5MB!';
        } else {
            // Verify actual file type using finfo
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime_type = finfo_file($finfo, $tmp_path);
            finfo_close($finfo);
            
            // Additional check using getimagesize
            $image_info = @getimagesize($tmp_path);
            
            // Allowed MIME types
            $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif'];
            
            // Map MIME to safe extension
            $mime_to_ext = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/gif' => 'gif'
            ];
            
            if (!in_array($mime_type, $allowed_mimes) || !$image_info) {
                $error = 'File harus berupa gambar valid (JPG, PNG, GIF)!';
            } else {
                $safe_ext = $mime_to_ext[$mime_type];
                $new_filename = 'profile_' . $_SESSION['user_id'] . '_' . time() . '.' . $safe_ext;
                $upload_path = $upload_dir . $new_filename;
                
                if (move_uploaded_file($tmp_path, $upload_path)) {
                    // Delete old photo if exists
                    if ($user['profile_photo'] && file_exists('../' . $user['profile_photo'])) {
                        unlink('../' . $user['profile_photo']);
                    }
                    
                    $db_path = 'uploads/profiles/' . $new_filename;
                    try {
                        $stmt = $pdo->prepare("UPDATE users SET profile_photo = ? WHERE id = ?");
                        if ($stmt->execute([$db_path, $_SESSION['user_id']])) {
                            $message = 'Foto profil admin berhasil diupload!';
                            // Refresh user data
                            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                            $stmt->execute([$_SESSION['user_id']]);
                            $user = $stmt->fetch();
                        }
                    } catch (PDOException $e) {
                        $error = 'Error database: ' . $e->getMessage();
                    }
                } else {
                    $error = 'Gagal mengupload file!';
                }
            }
        }
    } else {
        $error = 'Pilih file foto terlebih dahulu!';
    }
}

// Handle remove profile photo
if (isset($_POST['remove_photo'])) {
    if ($user['profile_photo'] && file_exists('../' . $user['profile_photo'])) {
        unlink('../' . $user['profile_photo']);
    }
    
    try {
        $stmt = $pdo->prepare("UPDATE users SET profile_photo = NULL WHERE id = ?");
        if ($stmt->execute([$_SESSION['user_id']])) {
            $message = 'Foto profil admin berhasil dihapus!';
            // Refresh user data
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch();
        }
    } catch (PDOException $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}

// Handle password change
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (!password_verify($current_password, $user['password'])) {
        $error = 'Password lama tidak sesuai!';
    } elseif (strlen($new_password) < 6) {
        $error = 'Password baru minimal 6 karakter!';
    } elseif ($new_password !== $confirm_password) {
        $error = 'Password baru dan konfirmasi tidak cocok!';
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        if ($stmt->execute([$hashed_password, $_SESSION['user_id']])) {
            $message = 'Password berhasil diubah!';
        } else {
            $error = 'Gagal mengubah password.';
        }
    }
}

// Get site statistics
$stats = [
    'total_users' => $pdo->query("SELECT COUNT(*) FROM users WHERE is_admin = 0")->fetchColumn(),
    'verified_users' => $pdo->query("SELECT COUNT(*) FROM users WHERE is_verified = 1 AND is_admin = 0")->fetchColumn(),
    'total_products' => $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn(),
    'total_orders' => $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Settings - <?php echo SITE_NAME; ?></title>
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
    <?php 
    $page_title = 'Admin Settings';
    include '../admin_nav.php'; 
    ?>
    
    <div class="container mx-auto px-4 py-8 max-w-6xl">
        <h2 class="text-3xl font-bold text-ff-dark mb-6">⚙️ Pengaturan Admin</h2>
        
        <?php if ($message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                ✅ <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                ❌ <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <!-- Profile Photo Section -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <h3 class="text-xl font-bold text-ff-dark mb-4">📸 Foto Profil Admin</h3>
            <div class="flex flex-col md:flex-row items-center md:items-start gap-6">
                <div class="text-center">
                    <?php if (isset($user['profile_photo']) && $user['profile_photo'] && file_exists('../' . $user['profile_photo'])): ?>
                        <img src="/<?php echo htmlspecialchars($user['profile_photo']); ?>" 
                             alt="Foto Profil Admin" 
                             class="w-32 h-32 rounded-full object-cover border-4 border-ff-orange shadow-lg">
                    <?php else: ?>
                        <div class="w-32 h-32 rounded-full bg-gradient-to-r from-ff-orange to-orange-600 flex items-center justify-center text-white text-5xl font-bold shadow-lg">
                            <?php echo strtoupper(substr($user['username'], 0, 2)); ?>
                        </div>
                    <?php endif; ?>
                    <p class="mt-2 text-sm text-gray-600 font-semibold">Admin</p>
                </div>
                
                <div class="flex-1 w-full">
                    <form method="POST" enctype="multipart/form-data" class="space-y-4">
                        <div>
                            <label class="block text-ff-dark font-medium mb-2">Upload Foto Profil Baru</label>
                            <input type="file" name="profile_photo" accept="image/*"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                            <p class="text-sm text-gray-500 mt-1">Format: JPG, PNG, GIF. Maksimal 5MB. Foto ini akan muncul di notifikasi yang Anda kirim ke user.</p>
                        </div>
                        
                        <div class="flex gap-3">
                            <button type="submit" name="upload_photo" 
                                    class="flex-1 bg-ff-orange hover:bg-orange-600 text-white font-bold py-3 px-4 rounded-lg transition">
                                Upload Foto
                            </button>
                            
                            <?php if (isset($user['profile_photo']) && $user['profile_photo']): ?>
                                <button type="submit" name="remove_photo" 
                                        onclick="return confirm('Hapus foto profil admin?')"
                                        class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-4 rounded-lg transition">
                                    Hapus Foto
                                </button>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Profile Settings -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-ff-dark mb-4">👤 Informasi Admin</h3>
                <form method="POST" class="space-y-4">
                    <div>
                        <label class="block text-ff-dark font-medium mb-2">Username</label>
                        <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" disabled
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 text-gray-600">
                        <p class="text-sm text-gray-500 mt-1">Username tidak bisa diubah</p>
                    </div>
                    
                    <div>
                        <label class="block text-ff-dark font-medium mb-2">Nama Lengkap</label>
                        <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                    </div>
                    
                    <div>
                        <label class="block text-ff-dark font-medium mb-2">Email</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                    </div>
                    
                    <div>
                        <label class="block text-ff-dark font-medium mb-2">Nomor Telepon</label>
                        <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                    </div>
                    
                    <button type="submit" name="update_profile" 
                            class="w-full bg-ff-orange hover:bg-orange-600 text-white font-bold py-3 px-4 rounded-lg transition">
                        Simpan Perubahan
                    </button>
                </form>
            </div>
            
            <!-- Password Settings -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-ff-dark mb-4">🔒 Ubah Password Admin</h3>
                <form method="POST" class="space-y-4">
                    <div>
                        <label class="block text-ff-dark font-medium mb-2">Password Lama</label>
                        <input type="password" name="current_password" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                    </div>
                    
                    <div>
                        <label class="block text-ff-dark font-medium mb-2">Password Baru</label>
                        <input type="password" name="new_password" required minlength="6"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                        <p class="text-sm text-gray-500 mt-1">Minimal 6 karakter</p>
                    </div>
                    
                    <div>
                        <label class="block text-ff-dark font-medium mb-2">Konfirmasi Password Baru</label>
                        <input type="password" name="confirm_password" required minlength="6"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                    </div>
                    
                    <button type="submit" name="change_password" 
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition">
                        Ubah Password
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Site Statistics -->
        <div class="bg-white rounded-xl shadow-lg p-6 mt-6">
            <h3 class="text-xl font-bold text-ff-dark mb-4">📊 Statistik Situs</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-blue-50 rounded-lg p-4 text-center">
                    <div class="text-3xl font-bold text-blue-600"><?php echo $stats['total_users']; ?></div>
                    <div class="text-sm text-gray-600 mt-1">Total Users</div>
                </div>
                <div class="bg-green-50 rounded-lg p-4 text-center">
                    <div class="text-3xl font-bold text-green-600"><?php echo $stats['verified_users']; ?></div>
                    <div class="text-sm text-gray-600 mt-1">Users Verified</div>
                </div>
                <div class="bg-orange-50 rounded-lg p-4 text-center">
                    <div class="text-3xl font-bold text-orange-600"><?php echo $stats['total_products']; ?></div>
                    <div class="text-sm text-gray-600 mt-1">Total Produk</div>
                </div>
                <div class="bg-purple-50 rounded-lg p-4 text-center">
                    <div class="text-3xl font-bold text-purple-600"><?php echo $stats['total_orders']; ?></div>
                    <div class="text-sm text-gray-600 mt-1">Total Orders</div>
                </div>
            </div>
        </div>
        
        <!-- Quick Links -->
        <div class="bg-white rounded-xl shadow-lg p-6 mt-6">
            <h3 class="text-xl font-bold text-ff-dark mb-4">🔗 Quick Actions</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="users.php" class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white rounded-lg p-4 text-center transition transform hover:scale-105">
                    <div class="text-2xl mb-2">👥</div>
                    <div class="font-bold">Kelola Users</div>
                </a>
                <a href="products.php" class="bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white rounded-lg p-4 text-center transition transform hover:scale-105">
                    <div class="text-2xl mb-2">🎮</div>
                    <div class="font-bold">Kelola Produk</div>
                </a>
                <a href="payment_settings.php" class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white rounded-lg p-4 text-center transition transform hover:scale-105">
                    <div class="text-2xl mb-2">💳</div>
                    <div class="font-bold">Payment Settings</div>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
