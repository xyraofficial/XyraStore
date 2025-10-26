<?php
require_once '../config.php';
require_once '../db.php';

check_admin();

$message = '';
$error = '';

// Handle toggle verification
if (isset($_GET['toggle_verify'])) {
    $user_id = (int)$_GET['toggle_verify'];
    $stmt = $pdo->prepare("SELECT is_verified FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();

    if ($user) {
        $new_status = $user['is_verified'] ? 0 : 1;
        $stmt = $pdo->prepare("UPDATE users SET is_verified = ? WHERE id = ?");
        if ($stmt->execute([$new_status, $user_id])) {
            $message = $new_status ? 'User berhasil diverifikasi!' : 'Verifikasi user berhasil dihapus!';
        }
    }
}

// Handle toggle mute
if (isset($_GET['toggle_mute'])) {
    $user_id = (int)$_GET['toggle_mute'];
    try {
        $stmt = $pdo->prepare("SELECT is_muted FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();

        if ($user) {
            $new_status = $user['is_muted'] ? 0 : 1;
            $stmt = $pdo->prepare("UPDATE users SET is_muted = ? WHERE id = ?");
            if ($stmt->execute([$new_status, $user_id])) {
                $message = $new_status ? 'User berhasil dimute!' : 'Mute user berhasil dihapus!';
            }
        }
    } catch (PDOException $e) {
        $error = 'Error: Jalankan update_database_new_features.sql terlebih dahulu!';
    }
}

// Handle toggle ban
if (isset($_GET['toggle_ban'])) {
    $user_id = (int)$_GET['toggle_ban'];
    try {
        $stmt = $pdo->prepare("SELECT is_banned FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();

        if ($user) {
            $new_status = $user['is_banned'] ? 0 : 1;
            $stmt = $pdo->prepare("UPDATE users SET is_banned = ? WHERE id = ?");
            if ($stmt->execute([$new_status, $user_id])) {
                $message = $new_status ? 'User berhasil di-ban!' : 'Ban user berhasil dihapus!';
            }
        }
    } catch (PDOException $e) {
        $error = 'Error: Jalankan update_database_new_features.sql terlebih dahulu!';
    }
}

// Handle delete user
if (isset($_GET['delete_user'])) {
    $user_id = (int)$_GET['delete_user'];
    try {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND is_admin = 0");
        if ($stmt->execute([$user_id])) {
            $message = 'User berhasil dihapus!';
        } else {
            $error = 'Gagal menghapus user!';
        }
    } catch (PDOException $e) {
        $error = 'Error: ' . $e->getMessage();
    }
}

$stmt = $pdo->query("SELECT users.*, (SELECT COUNT(*) FROM orders WHERE user_id = users.id) as total_orders FROM users WHERE is_admin = 0 ORDER BY created_at DESC");
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Users - <?php echo SITE_NAME; ?></title>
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
    $page_title = 'Kelola Users';
    include '../admin_nav.php'; 
    ?>

    <div class="container mx-auto px-4 py-8">
        <h2 class="text-2xl md:text-3xl font-bold text-ff-dark mb-6">👥 Kelola Users</h2>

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

        <!-- Users Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full min-w-max">
                    <thead class="bg-ff-blue text-white">
                        <tr>
                            <th class="px-3 py-3 text-left text-xs font-medium uppercase whitespace-nowrap">ID</th>
                            <th class="px-3 py-3 text-left text-xs font-medium uppercase whitespace-nowrap">Profil</th>
                            <th class="px-3 py-3 text-left text-xs font-medium uppercase whitespace-nowrap">Username</th>
                            <th class="px-3 py-3 text-left text-xs font-medium uppercase whitespace-nowrap hidden md:table-cell">Email</th>
                            <th class="px-3 py-3 text-left text-xs font-medium uppercase whitespace-nowrap hidden lg:table-cell">Nama</th>
                            <th class="px-3 py-3 text-left text-xs font-medium uppercase whitespace-nowrap hidden sm:table-cell">Pesanan</th>
                            <th class="px-3 py-3 text-left text-xs font-medium uppercase whitespace-nowrap">Status</th>
                            <th class="px-3 py-3 text-left text-xs font-medium uppercase whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($users as $user): ?>
                            <tr class="hover:bg-ff-gray">
                                <td class="px-3 py-3 text-sm font-bold whitespace-nowrap">#<?php echo $user['id']; ?></td>
                                <td class="px-3 py-3">
                                    <?php if (isset($user['profile_photo']) && $user['profile_photo'] && file_exists('../' . $user['profile_photo'])): ?>
                                        <img src="/<?php echo htmlspecialchars($user['profile_photo']); ?>" 
                                             alt="<?php echo htmlspecialchars($user['username']); ?>" 
                                             class="w-10 h-10 rounded-full object-cover border-2 border-ff-orange">
                                    <?php else: ?>
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center text-white font-bold text-sm">
                                            <?php echo strtoupper(substr($user['username'], 0, 2)); ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-3 py-3">
                                    <div class="flex items-center space-x-2">
                                        <span class="font-medium text-sm whitespace-nowrap"><?php echo htmlspecialchars($user['username']); ?></span>
                                        <?php if ($user['is_verified']): ?>
                                            <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" title="Terverifikasi">
                                                <circle cx="12" cy="12" r="10" fill="#1DA1F2"/>
                                                <path d="M9 12L11 14L15 10" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-3 py-3 text-sm hidden md:table-cell max-w-xs truncate"><?php echo htmlspecialchars($user['email']); ?></td>
                                <td class="px-3 py-3 text-sm hidden lg:table-cell max-w-xs truncate"><?php echo htmlspecialchars($user['full_name']); ?></td>
                                <td class="px-3 py-3 hidden sm:table-cell">
                                    <span class="bg-ff-orange text-white px-2 py-1 rounded-full font-bold text-xs">
                                        <?php echo $user['total_orders']; ?>
                                    </span>
                                </td>
                                <td class="px-3 py-3">
                                    <div class="flex flex-col gap-1">
                                        <?php if ($user['is_verified']): ?>
                                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold whitespace-nowrap text-center">
                                                ✅ Verified
                                            </span>
                                        <?php endif; ?>
                                        <?php if (isset($user['is_muted']) && $user['is_muted']): ?>
                                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold whitespace-nowrap text-center">
                                                🔇 Muted
                                            </span>
                                        <?php endif; ?>
                                        <?php if (isset($user['is_banned']) && $user['is_banned']): ?>
                                            <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold whitespace-nowrap text-center">
                                                🚫 Banned
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-3 py-3">
                                    <div class="flex flex-col gap-1">
                                        <a href="?toggle_verify=<?php echo $user['id']; ?>" 
                                           onclick="return confirm('<?php echo $user['is_verified'] ? 'Hapus verifikasi?' : 'Verifikasi user?'; ?>')"
                                           class="<?php echo $user['is_verified'] ? 'bg-gray-600 hover:bg-gray-700' : 'bg-blue-600 hover:bg-blue-700'; ?> text-white px-3 py-2 rounded-lg text-xs font-medium transition whitespace-nowrap text-center"
                                           title="<?php echo $user['is_verified'] ? 'Hapus Verifikasi' : 'Verifikasi User'; ?>">
                                            ✓ <?php echo $user['is_verified'] ? 'Unverify' : 'Verify'; ?>
                                        </a>
                                        
                                        <a href="?toggle_mute=<?php echo $user['id']; ?>" 
                                           onclick="return confirm('<?php echo (isset($user['is_muted']) && $user['is_muted']) ? 'Unmute user?' : 'Mute user?'; ?>')"
                                           class="<?php echo (isset($user['is_muted']) && $user['is_muted']) ? 'bg-gray-600 hover:bg-gray-700' : 'bg-yellow-600 hover:bg-yellow-700'; ?> text-white px-3 py-2 rounded-lg text-xs font-medium transition whitespace-nowrap text-center"
                                           title="<?php echo (isset($user['is_muted']) && $user['is_muted']) ? 'Unmute User' : 'Mute User'; ?>">
                                            🔇 <?php echo (isset($user['is_muted']) && $user['is_muted']) ? 'Unmute' : 'Mute'; ?>
                                        </a>
                                        
                                        <a href="?toggle_ban=<?php echo $user['id']; ?>" 
                                           onclick="return confirm('<?php echo (isset($user['is_banned']) && $user['is_banned']) ? 'Unban user?' : 'Ban user?'; ?>')"
                                           class="<?php echo (isset($user['is_banned']) && $user['is_banned']) ? 'bg-gray-600 hover:bg-gray-700' : 'bg-orange-600 hover:bg-orange-700'; ?> text-white px-3 py-2 rounded-lg text-xs font-medium transition whitespace-nowrap text-center"
                                           title="<?php echo (isset($user['is_banned']) && $user['is_banned']) ? 'Unban User' : 'Ban User'; ?>">
                                            🚫 <?php echo (isset($user['is_banned']) && $user['is_banned']) ? 'Unban' : 'Ban'; ?>
                                        </a>
                                        
                                        <a href="?delete_user=<?php echo $user['id']; ?>" 
                                           onclick="return confirm('YAKIN HAPUS USER INI? Semua data akan hilang permanen!')"
                                           class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-xs font-medium transition whitespace-nowrap text-center"
                                           title="Hapus User">
                                            🗑️ Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if (empty($users)): ?>
            <div class="bg-white rounded-xl shadow-lg p-12 text-center mt-6">
                <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <h3 class="text-2xl font-bold text-gray-400 mb-2">Belum Ada User</h3>
                <p class="text-gray-500">User yang mendaftar akan muncul di sini</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
