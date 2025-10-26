<?php
require_once 'config.php';
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize_input($_POST['username']);
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        if (isset($user['is_banned']) && $user['is_banned']) {
            $error = '🚫 Akun Anda telah di-banned! Silakan hubungi admin untuk informasi lebih lanjut.';
        } else {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['is_admin'] = $user['is_admin'];
            
            if (isset($user['is_muted']) && $user['is_muted']) {
                $_SESSION['is_muted'] = true;
            }
            
            if ($user['is_admin']) {
                header('Location: admin/index.php');
            } else {
                header('Location: index.php');
            }
            exit();
        }
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo SITE_NAME; ?></title>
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
<body class="bg-gradient-to-br from-ff-blue via-gray-900 to-ff-blue min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Logo & Title -->
        <div class="text-center mb-8">
            <div class="inline-block bg-white/10 backdrop-blur-sm rounded-2xl px-6 py-3 mb-4">
                <h1 class="text-3xl md:text-4xl font-bold text-ff-orange">🔥 <?php echo SITE_NAME; ?></h1>
            </div>
            <p class="text-white text-sm">Akun Free Fire Termurah & Terpercaya</p>
        </div>
        
        <!-- Login Form -->
        <div class="bg-white rounded-2xl shadow-2xl p-6 md:p-8">
            <h2 class="text-2xl font-bold text-ff-dark mb-6 text-center">Masuk ke Akun</h2>
            
            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
                    ❌ <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" class="space-y-4">
                <div>
                    <label class="block text-ff-dark font-medium mb-2 text-sm">Username atau Email</label>
                    <input type="text" name="username" required 
                           placeholder="Masukkan username atau email"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange text-sm">
                </div>
                
                <div>
                    <label class="block text-ff-dark font-medium mb-2 text-sm">Password</label>
                    <input type="password" name="password" required 
                           placeholder="Masukkan password"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange text-sm">
                </div>
                
                <button type="submit" 
                        class="w-full bg-ff-orange hover:bg-orange-600 text-white font-bold py-3 px-4 rounded-lg transition duration-200 transform hover:scale-105">
                    🔓 Login
                </button>
            </form>
            
            <!-- Register Link -->
            <div class="mt-6 text-center">
                <p class="text-gray-600 text-sm">
                    Belum punya akun? 
                    <a href="register.php" class="text-ff-orange hover:text-orange-600 font-bold">Daftar Sekarang</a>
                </p>
            </div>
            
            <!-- Back to Home -->
            <div class="mt-4 text-center">
                <a href="index.php" class="text-gray-500 hover:text-ff-orange text-sm transition">
                    ← Kembali ke Beranda
                </a>
            </div>
        </div>
        
        <!-- Features -->
        <div class="mt-6 grid grid-cols-3 gap-3 text-center">
            <div class="bg-white/10 backdrop-blur-sm rounded-lg p-3">
                <div class="text-2xl font-bold text-ff-orange mb-1">100+</div>
                <div class="text-white text-xs">Akun</div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-lg p-3">
                <div class="text-2xl font-bold text-ff-green mb-1">Aman</div>
                <div class="text-white text-xs">Terpercaya</div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-lg p-3">
                <div class="text-2xl font-bold text-ff-warning mb-1">24/7</div>
                <div class="text-white text-xs">Support</div>
            </div>
        </div>
    </div>
</body>
</html>
