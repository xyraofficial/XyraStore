<?php
require_once '../config.php';
require_once '../db.php';

check_admin();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $sql = "CREATE TABLE IF NOT EXISTS notifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NULL COMMENT 'NULL means message to all users',
            title VARCHAR(255) NOT NULL,
            message TEXT NOT NULL,
            message_type ENUM('info', 'announcement', 'warning', 'success', 'urgent') DEFAULT 'info',
            template_used VARCHAR(50) DEFAULT 'default',
            is_read TINYINT(1) DEFAULT 0,
            created_by INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX idx_user_id (user_id),
            INDEX idx_is_read (is_read),
            INDEX idx_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        $pdo->exec($sql);
        $message = 'Tabel notifications berhasil dibuat!';
    } catch (PDOException $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}

try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM information_schema.tables 
                         WHERE table_schema = '" . DB_NAME . "' 
                         AND table_name = 'notifications'");
    $result = $stmt->fetch();
    $table_exists = $result['count'] > 0;
} catch (PDOException $e) {
    $table_exists = false;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Notifications - <?php echo SITE_NAME; ?></title>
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
    <?php $page_title = 'Setup Notifications'; include '../admin_nav.php'; ?>
    
    <div class="container mx-auto px-4 py-8 max-w-4xl">
        <h2 class="text-3xl font-bold text-ff-dark mb-8">Setup Sistem Notifikasi</h2>
        
        <?php if ($message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                <?php echo $message; ?>
                <div class="mt-2">
                    <a href="messages.php" class="font-bold hover:underline">→ Lanjut ke Halaman Kirim Pesan</a>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <div class="bg-white rounded-xl shadow-lg p-8">
            <?php if ($table_exists): ?>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
                    <div class="flex items-center space-x-3">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h3 class="text-lg font-bold text-blue-800">Sistem Notifikasi Sudah Aktif!</h3>
                            <p class="text-blue-700">Tabel notifications sudah dibuat dan siap digunakan.</p>
                        </div>
                    </div>
                </div>
                
                <div class="text-center">
                    <a href="messages.php" class="inline-block bg-ff-orange hover:bg-orange-600 text-white font-bold py-3 px-8 rounded-lg transition">
                        Kirim Pesan ke User
                    </a>
                </div>
            <?php else: ?>
                <div class="text-center mb-8">
                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                    <h3 class="text-2xl font-bold text-ff-dark mb-2">Setup Sistem Notifikasi</h3>
                    <p class="text-gray-600 mb-6">Klik tombol di bawah untuk membuat tabel notifications</p>
                </div>
                
                <form method="POST" action="">
                    <button type="submit" class="w-full bg-ff-orange hover:bg-orange-600 text-white font-bold py-4 px-6 rounded-lg transition transform hover:scale-105">
                        Buat Tabel Notifications
                    </button>
                </form>
                
                <div class="mt-8 bg-gray-50 rounded-lg p-6">
                    <h4 class="font-bold text-gray-800 mb-3">Fitur Sistem Notifikasi:</h4>
                    <ul class="text-gray-600 space-y-2">
                        <li>✅ Kirim pesan ke semua user atau user tertentu</li>
                        <li>✅ Template pesan yang keren (Info, Pengumuman, Warning, dll)</li>
                        <li>✅ Notifikasi icon di navigation bar user</li>
                        <li>✅ Halaman khusus untuk user melihat semua notifikasi</li>
                        <li>✅ Tandai notifikasi sudah dibaca/belum dibaca</li>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
