<?php
require_once 'config.php';
require_once 'db.php';

check_auth();

$message = '';
$error = '';

// Get current user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize_input($_POST['full_name']);
    $phone = sanitize_input($_POST['phone']);
    $address = isset($_POST['address']) ? sanitize_input($_POST['address']) : '';
    
    // Validate
    if (strlen($phone) < 10) {
        $error = 'Nomor telepon minimal 10 digit!';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE users SET full_name = ?, phone = ?, address = ? WHERE id = ?");
            
            if ($stmt->execute([$full_name, $phone, $address, $_SESSION['user_id']])) {
                $message = 'Data profil berhasil diperbarui! Silakan hubungi admin untuk verifikasi akun Anda.';
                // Refresh user data
                $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->execute([$_SESSION['user_id']]);
                $user = $stmt->fetch();
            } else {
                $error = 'Gagal memperbarui data profil.';
            }
        } catch (PDOException $e) {
            $error = 'Terjadi kesalahan: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lengkapi Data - <?php echo SITE_NAME; ?></title>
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
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-2xl shadow-2xl p-6 md:p-8">
                <div class="text-center mb-6">
                    <div class="text-6xl mb-4">📝</div>
                    <h2 class="text-2xl md:text-3xl font-bold text-ff-dark mb-2">Lengkapi Data Profil</h2>
                    <p class="text-gray-600">Lengkapi data profil Anda untuk mengajukan verifikasi akun</p>
                </div>
                
                <?php if ($user['is_verified']): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="12" r="10" fill="#10B981"/>
                                <path d="M9 12L11 14L15 10" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span class="font-semibold">✅ Akun Anda sudah terverifikasi!</span>
                        </div>
                    </div>
                <?php elseif (!empty($user['full_name']) && !empty($user['phone'])): ?>
                    <div class="bg-blue-100 border border-blue-400 text-blue-800 px-4 py-3 rounded-lg mb-6">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2 animate-spin" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="12" r="10" stroke="#1E40AF" stroke-width="2" fill="none"/>
                                <path d="M12 2 A10 10 0 0 1 22 12" stroke="#3B82F6" stroke-width="2" fill="none"/>
                            </svg>
                            <div>
                                <p class="font-semibold">⏳ Dalam Proses Verifikasi</p>
                                <p class="text-sm mt-1">Data profil Anda sudah lengkap dan sedang dalam proses verifikasi oleh admin. Mohon tunggu 1-3 hari kerja.</p>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-3 rounded-lg mb-6">
                        <p class="font-semibold">⚠️ Akun belum terverifikasi</p>
                        <p class="text-sm mt-1">Lengkapi data profil Anda dan hubungi admin untuk verifikasi agar bisa mulai jual akun.</p>
                    </div>
                <?php endif; ?>
                
                <?php if ($message): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" class="space-y-6">
                    <div>
                        <label class="block text-ff-dark font-medium mb-2">Username</label>
                        <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" disabled
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 text-gray-600">
                    </div>
                    
                    <div>
                        <label class="block text-ff-dark font-medium mb-2">Email</label>
                        <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 text-gray-600">
                    </div>
                    
                    <div>
                        <label class="block text-ff-dark font-medium mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange"
                               placeholder="Masukkan nama lengkap Anda">
                    </div>
                    
                    <div>
                        <label class="block text-ff-dark font-medium mb-2">Nomor Telepon/WhatsApp <span class="text-red-500">*</span></label>
                        <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange"
                               placeholder="08123456789">
                        <p class="text-sm text-gray-600 mt-1">Nomor yang bisa dihubungi untuk verifikasi</p>
                    </div>
                    
                    <div>
                        <label class="block text-ff-dark font-medium mb-2">Alamat (Opsional)</label>
                        <textarea name="address" rows="3"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange"
                                  placeholder="Masukkan alamat lengkap Anda"><?php echo htmlspecialchars($user['address']); ?></textarea>
                    </div>
                    
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <h4 class="font-bold text-blue-800 mb-2">ℹ️ Informasi Penting</h4>
                        <ul class="text-blue-700 text-sm space-y-1">
                            <li>• Pastikan data yang diisi benar dan valid</li>
                            <li>• Admin akan menghubungi Anda untuk proses verifikasi</li>
                            <li>• Setelah terverifikasi, Anda bisa mulai jual akun</li>
                            <li>• Proses verifikasi biasanya 1-3 hari kerja</li>
                        </ul>
                    </div>
                    
                    <button type="submit" 
                            class="w-full bg-ff-orange hover:bg-orange-600 text-white font-bold py-3 px-4 rounded-lg transition duration-200 transform hover:scale-105">
                        Simpan Data Profil
                    </button>
                </form>
                
                <div class="mt-6 text-center">
                    <a href="dashboard.php" class="text-gray-600 hover:text-ff-orange transition">← Kembali ke Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
