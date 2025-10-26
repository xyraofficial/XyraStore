<?php
require_once '../config.php';
require_once '../db.php';

check_admin();

$message = '';
$error = '';

// Check if notifications table exists
try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'notifications'");
    $table_exists = $stmt->rowCount() > 0;
} catch (PDOException $e) {
    $table_exists = false;
}

if (!$table_exists) {
    header('Location: setup_notifications.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $send_to = $_POST['send_to'];
    $specific_user_id = $send_to === 'specific' ? (int)$_POST['user_id'] : null;
    $title = sanitize_input($_POST['title']);
    $message_content = sanitize_input($_POST['message']);
    $message_type = $_POST['message_type'];
    $template = $_POST['template'];
    
    try {
        if ($send_to === 'all') {
            $stmt = $pdo->query("SELECT id FROM users WHERE is_admin = 0");
            $users = $stmt->fetchAll();
            
            foreach ($users as $user) {
                $stmt = $pdo->prepare("INSERT INTO notifications (user_id, title, message, message_type, template_used, created_by) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$user['id'], $title, $message_content, $message_type, $template, $_SESSION['user_id']]);
            }
            $message = 'Pesan berhasil dikirim ke semua user (' . count($users) . ' user)!';
        } else {
            $stmt = $pdo->prepare("INSERT INTO notifications (user_id, title, message, message_type, template_used, created_by) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$specific_user_id, $title, $message_content, $message_type, $template, $_SESSION['user_id']]);
            $message = 'Pesan berhasil dikirim ke user!';
        }
    } catch (PDOException $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}

// Get all non-admin users
$stmt = $pdo->query("SELECT id, username, email FROM users WHERE is_admin = 0 ORDER BY username");
$users = $stmt->fetchAll();

// Get recent notifications
$stmt = $pdo->query("SELECT n.*, u.username as recipient_username, a.username as sender_username 
                     FROM notifications n 
                     LEFT JOIN users u ON n.user_id = u.id 
                     JOIN users a ON n.created_by = a.id 
                     ORDER BY n.created_at DESC LIMIT 10");
$recent_notifications = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirim Pesan - <?php echo SITE_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .template-preview {
            display: none;
        }
        .template-preview.active {
            display: block;
        }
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
    <?php $page_title = 'Kirim Pesan'; include '../admin_nav.php'; ?>
    
    <div class="container mx-auto px-4 py-8 max-w-7xl">
        <h2 class="text-3xl font-bold text-ff-dark mb-8">📬 Kirim Pesan ke User</h2>
        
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
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Form Section -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-ff-dark mb-6">Buat Pesan Baru</h3>
                
                <form method="POST" action="" id="messageForm" class="space-y-4">
                    <!-- Send To -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Kirim Ke</label>
                        <select name="send_to" id="sendTo" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                            <option value="all">Semua User</option>
                            <option value="specific">User Tertentu</option>
                        </select>
                    </div>
                    
                    <!-- Specific User Selection -->
                    <div id="userSelection" style="display: none;">
                        <label class="block text-gray-700 font-medium mb-2">Pilih User</label>
                        <select name="user_id" id="userId"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                            <option value="">-- Pilih User --</option>
                            <?php foreach ($users as $user): ?>
                                <option value="<?php echo $user['id']; ?>">
                                    <?php echo htmlspecialchars($user['username']); ?> (<?php echo htmlspecialchars($user['email']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <!-- Template Selection -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Template Pesan</label>
                        <select name="template" id="templateSelect" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                            <option value="default">Default</option>
                            <option value="announcement">📢 Pengumuman Penting</option>
                            <option value="promo">🎉 Promosi/Event</option>
                            <option value="reminder">⏰ Pengingat</option>
                            <option value="congratulations">🎊 Selamat</option>
                            <option value="warning">⚠️ Peringatan</option>
                        </select>
                    </div>
                    
                    <!-- Message Type -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Tipe Pesan</label>
                        <select name="message_type" id="messageType" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                            <option value="info">ℹ️ Info</option>
                            <option value="announcement">📣 Pengumuman</option>
                            <option value="warning">⚠️ Peringatan</option>
                            <option value="success">✅ Sukses</option>
                            <option value="urgent">🚨 Penting</option>
                        </select>
                    </div>
                    
                    <!-- Title -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Judul Pesan</label>
                        <input type="text" name="title" id="messageTitle" required
                               placeholder="Contoh: Promo Spesial Hari Ini!"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                    </div>
                    
                    <!-- Message -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Isi Pesan</label>
                        <textarea name="message" id="messageContent" rows="5" required
                                  placeholder="Tulis pesan Anda di sini..."
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange"></textarea>
                    </div>
                    
                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full bg-ff-orange hover:bg-orange-600 text-white font-bold py-3 px-6 rounded-lg transition transform hover:scale-105">
                        📨 Kirim Pesan
                    </button>
                </form>
            </div>
            
            <!-- Preview & Recent Notifications Section -->
            <div class="space-y-6">
                <!-- Preview -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-ff-dark mb-4">👁️ Preview Pesan</h3>
                    <div id="messagePreview" class="border-2 border-gray-200 rounded-lg p-4 min-h-[200px]">
                        <p class="text-gray-400 text-center py-8">Preview pesan akan muncul di sini...</p>
                    </div>
                </div>
                
                <!-- Recent Notifications -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-xl font-bold text-ff-dark mb-4">📋 Pesan Terakhir</h3>
                    <div class="space-y-3">
                        <?php if (empty($recent_notifications)): ?>
                            <p class="text-gray-400 text-center py-4">Belum ada pesan yang dikirim</p>
                        <?php else: ?>
                            <?php foreach ($recent_notifications as $notif): ?>
                                <div class="border-l-4 <?php 
                                    echo $notif['message_type'] == 'info' ? 'border-blue-500' :
                                         ($notif['message_type'] == 'announcement' ? 'border-purple-500' :
                                         ($notif['message_type'] == 'warning' ? 'border-yellow-500' :
                                         ($notif['message_type'] == 'success' ? 'border-green-500' : 'border-red-500')));
                                ?> bg-gray-50 p-3 rounded-r-lg">
                                    <div class="font-bold text-sm text-ff-dark"><?php echo htmlspecialchars($notif['title']); ?></div>
                                    <div class="text-xs text-gray-600 mt-1">
                                        Ke: <?php echo $notif['recipient_username'] ?: 'Semua User'; ?> | 
                                        <?php echo date('d/m/Y H:i', strtotime($notif['created_at'])); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Toggle user selection
        document.getElementById('sendTo').addEventListener('change', function() {
            const userSelection = document.getElementById('userSelection');
            const userId = document.getElementById('userId');
            if (this.value === 'specific') {
                userSelection.style.display = 'block';
                userId.required = true;
            } else {
                userSelection.style.display = 'none';
                userId.required = false;
            }
            updatePreview();
        });
        
        // Update preview
        function updatePreview() {
            const title = document.getElementById('messageTitle').value || 'Judul Pesan';
            const content = document.getElementById('messageContent').value || 'Isi pesan...';
            const type = document.getElementById('messageType').value;
            const sendTo = document.getElementById('sendTo').value;
            
            let bgColor = 'bg-blue-50';
            let borderColor = 'border-blue-500';
            let iconColor = 'text-blue-600';
            let icon = 'ℹ️';
            
            if (type === 'announcement') {
                bgColor = 'bg-purple-50';
                borderColor = 'border-purple-500';
                iconColor = 'text-purple-600';
                icon = '📣';
            } else if (type === 'warning') {
                bgColor = 'bg-yellow-50';
                borderColor = 'border-yellow-500';
                iconColor = 'text-yellow-600';
                icon = '⚠️';
            } else if (type === 'success') {
                bgColor = 'bg-green-50';
                borderColor = 'border-green-500';
                iconColor = 'text-green-600';
                icon = '✅';
            } else if (type === 'urgent') {
                bgColor = 'bg-red-50';
                borderColor = 'border-red-500';
                iconColor = 'text-red-600';
                icon = '🚨';
            }
            
            const sendToText = sendTo === 'all' ? 'Ke: Semua User' : 'Ke: User Tertentu';
            
            document.getElementById('messagePreview').innerHTML = `
                <div class="${bgColor} border-l-4 ${borderColor} rounded-lg p-4">
                    <div class="flex items-start space-x-3">
                        <div class="text-2xl">${icon}</div>
                        <div class="flex-1">
                            <div class="font-bold text-lg ${iconColor} mb-1">${title}</div>
                            <div class="text-gray-700 text-sm mb-2">${content}</div>
                            <div class="text-xs text-gray-500">${sendToText} • Baru saja</div>
                        </div>
                    </div>
                </div>
            `;
        }
        
        // Add event listeners for live preview
        document.getElementById('messageTitle').addEventListener('input', updatePreview);
        document.getElementById('messageContent').addEventListener('input', updatePreview);
        document.getElementById('messageType').addEventListener('change', updatePreview);
        document.getElementById('sendTo').addEventListener('change', updatePreview);
        
        // Initial preview
        updatePreview();
    </script>
</body>
</html>
