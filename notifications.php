<?php
require_once 'config.php';
require_once 'db.php';

check_auth();

$message = '';

// Mark notification as read
if (isset($_GET['mark_read']) && is_numeric($_GET['mark_read'])) {
    $notif_id = (int)$_GET['mark_read'];
    try {
        $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND (user_id = ? OR user_id IS NULL)");
        $stmt->execute([$notif_id, $_SESSION['user_id']]);
        $message = 'Notifikasi ditandai sudah dibaca!';
    } catch (PDOException $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}

// Mark all as read
if (isset($_GET['mark_all_read'])) {
    try {
        $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE (user_id = ? OR user_id IS NULL) AND is_read = 0");
        $stmt->execute([$_SESSION['user_id']]);
        $message = 'Semua notifikasi ditandai sudah dibaca!';
    } catch (PDOException $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}

// Delete single notification
if (isset($_GET['delete_notif']) && is_numeric($_GET['delete_notif'])) {
    $notif_id = (int)$_GET['delete_notif'];
    try {
        $stmt = $pdo->prepare("DELETE FROM notifications WHERE id = ? AND user_id = ?");
        $stmt->execute([$notif_id, $_SESSION['user_id']]);
        if ($stmt->rowCount() > 0) {
            $message = 'Notifikasi berhasil dihapus!';
        } else {
            $error = 'Notifikasi tidak dapat dihapus! Hanya notifikasi pribadi yang bisa dihapus.';
        }
    } catch (PDOException $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}

// Delete all read notifications
if (isset($_GET['delete_all_read'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM notifications WHERE user_id = ? AND is_read = 1");
        $stmt->execute([$_SESSION['user_id']]);
        $message = 'Semua notifikasi pribadi yang sudah dibaca berhasil dihapus!';
    } catch (PDOException $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}

// Get admin info for profile display
$admin_info = null;
try {
    $stmt = $pdo->query("SELECT username, full_name, email, profile_photo FROM users WHERE is_admin = 1 LIMIT 1");
    $admin_info = $stmt->fetch();
} catch (PDOException $e) {
    $admin_info = null;
}

// Get all notifications for this user
try {
    $stmt = $pdo->prepare("SELECT n.*, u.username as sender_username, u.full_name as sender_fullname
                           FROM notifications n 
                           LEFT JOIN users u ON n.created_by = u.id 
                           WHERE (n.user_id = ? OR n.user_id IS NULL)
                           ORDER BY n.is_read ASC, n.created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $notifications = $stmt->fetchAll();
    
    // Count unread
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM notifications WHERE (user_id = ? OR user_id IS NULL) AND is_read = 0");
    $stmt->execute([$_SESSION['user_id']]);
    $result = $stmt->fetch();
    $unread_count = $result['count'];
} catch (PDOException $e) {
    $notifications = [];
    $unread_count = 0;
    $error = 'Tabel notifications belum dibuat. Silakan hubungi admin.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - <?php echo SITE_NAME; ?></title>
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
    
    <div class="container mx-auto px-4 py-8 max-w-4xl">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
            <div>
                <h2 class="text-3xl font-bold text-ff-dark">🔔 Notifikasi</h2>
                <?php if ($unread_count > 0): ?>
                    <p class="text-gray-600 mt-1">Anda memiliki <span class="font-bold text-ff-orange"><?php echo $unread_count; ?></span> notifikasi belum dibaca</p>
                <?php else: ?>
                    <p class="text-gray-600 mt-1">Semua notifikasi sudah dibaca</p>
                <?php endif; ?>
            </div>
            
            <div class="flex gap-2">
                <?php if ($unread_count > 0): ?>
                    <a href="?mark_all_read=1" 
                       class="bg-ff-orange hover:bg-orange-600 text-white px-4 py-2 rounded-lg transition text-sm font-medium"
                       onclick="return confirm('Tandai semua notifikasi sebagai sudah dibaca?')">
                        ✓ Tandai Semua Sudah Dibaca
                    </a>
                <?php endif; ?>
                <?php if (!empty($notifications)): ?>
                    <a href="?delete_all_read=1" 
                       class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition text-sm font-medium"
                       onclick="return confirm('Hapus semua notifikasi yang sudah dibaca?')">
                        🗑️ Hapus Notifikasi Terbaca
                    </a>
                <?php endif; ?>
            </div>
        </div>
        
        <?php if ($message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                ✅ <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                ❌ <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if (empty($notifications)): ?>
            <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                </svg>
                <h3 class="text-2xl font-bold text-gray-400 mb-2">Belum Ada Notifikasi</h3>
                <p class="text-gray-500">Notifikasi dari admin akan muncul di sini</p>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($notifications as $notif): ?>
                    <?php
                        $bgColor = $notif['is_read'] ? 'bg-gray-50' : 'bg-white';
                        $borderColor = 'border-gray-200';
                        $iconColor = 'text-blue-600';
                        $icon = 'ℹ️';
                        
                        if ($notif['message_type'] === 'announcement') {
                            $borderColor = 'border-purple-500';
                            $iconColor = 'text-purple-600';
                            $icon = '📣';
                        } elseif ($notif['message_type'] === 'warning') {
                            $borderColor = 'border-yellow-500';
                            $iconColor = 'text-yellow-600';
                            $icon = '⚠️';
                        } elseif ($notif['message_type'] === 'success') {
                            $borderColor = 'border-green-500';
                            $iconColor = 'text-green-600';
                            $icon = '✅';
                        } elseif ($notif['message_type'] === 'urgent') {
                            $borderColor = 'border-red-500';
                            $iconColor = 'text-red-600';
                            $icon = '🚨';
                        } else {
                            $borderColor = 'border-blue-500';
                        }
                    ?>
                    <div class="<?php echo $bgColor; ?> border-l-4 <?php echo $borderColor; ?> rounded-r-xl shadow-md hover:shadow-lg transition overflow-hidden">
                        <div class="p-4 md:p-6">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0">
                                    <?php if ($admin_info): ?>
                                        <div class="text-center">
                                            <?php if (isset($admin_info['profile_photo']) && $admin_info['profile_photo'] && file_exists($admin_info['profile_photo'])): ?>
                                                <img src="/<?php echo htmlspecialchars($admin_info['profile_photo']); ?>" 
                                                     alt="Admin" 
                                                     class="w-12 h-12 rounded-full object-cover border-2 border-ff-orange">
                                            <?php else: ?>
                                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-ff-orange to-orange-600 flex items-center justify-center text-white font-bold text-lg">
                                                    <?php echo strtoupper(substr($admin_info['username'], 0, 2)); ?>
                                                </div>
                                            <?php endif; ?>
                                            <p class="text-xs text-gray-600 mt-1 text-center">Admin</p>
                                        </div>
                                    <?php else: ?>
                                        <div class="text-3xl"><?php echo $icon; ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2 mb-2">
                                        <h3 class="text-lg md:text-xl font-bold <?php echo $iconColor; ?> truncate">
                                            <?php echo htmlspecialchars($notif['title']); ?>
                                        </h3>
                                        <?php if (!$notif['is_read']): ?>
                                            <span class="inline-flex items-center px-2 py-1 bg-ff-orange text-white text-xs font-bold rounded-full">
                                                BARU
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <p class="text-gray-700 mb-3 whitespace-pre-wrap"><?php echo htmlspecialchars($notif['message']); ?></p>
                                    
                                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-sm text-gray-500">
                                        <div class="flex items-center space-x-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <span><?php echo date('d/m/Y H:i', strtotime($notif['created_at'])); ?></span>
                                        </div>
                                        
                                        <div class="flex gap-2">
                                            <?php if (!$notif['is_read']): ?>
                                                <a href="?mark_read=<?php echo $notif['id']; ?>" 
                                                   class="inline-flex items-center text-ff-orange hover:text-orange-600 font-medium">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                    Tandai Dibaca
                                                </a>
                                            <?php endif; ?>
                                            <a href="?delete_notif=<?php echo $notif['id']; ?>" 
                                               class="inline-flex items-center text-red-600 hover:text-red-700 font-medium"
                                               onclick="return confirm('Hapus notifikasi ini?')">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                                Hapus
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
