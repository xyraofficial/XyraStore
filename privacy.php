<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy - <?php echo SITE_NAME; ?></title>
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
    if (isset($_SESSION['user_id'])) {
        include 'user_nav.php'; 
    } else {
        echo '<nav class="bg-gradient-to-r from-ff-blue to-ff-orange shadow-lg">
            <div class="container mx-auto px-4 py-4">
                <div class="flex items-center justify-between">
                    <a href="index.php" class="text-2xl font-bold text-white">🔥 ' . SITE_NAME . '</a>
                </div>
            </div>
        </nav>';
    }
    ?>
    
    <div class="container mx-auto px-4 py-12">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-2xl shadow-2xl p-8 md:p-12">
                <div class="text-center mb-8">
                    <h1 class="text-4xl font-bold text-ff-dark mb-4">🔒 Kebijakan Privasi</h1>
                    <p class="text-gray-600">Terakhir diperbarui: <?php echo date('d F Y'); ?></p>
                </div>

                <div class="prose max-w-none">
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-ff-dark mb-4">1. Pendahuluan</h2>
                        <p class="text-gray-600 leading-relaxed mb-4">
                            <?php echo SITE_NAME; ?> berkomitmen untuk melindungi privasi pengunjung dan pengguna website kami. 
                            Kebijakan privasi ini menjelaskan bagaimana kami mengumpulkan, menggunakan, dan melindungi informasi pribadi Anda.
                        </p>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-ff-dark mb-4">2. Informasi yang Kami Kumpulkan</h2>
                        <p class="text-gray-600 leading-relaxed mb-4">Kami mengumpulkan informasi berikut:</p>
                        <ul class="list-disc pl-6 text-gray-600 space-y-2">
                            <li><strong>Informasi Pribadi:</strong> Nama lengkap, username, email, nomor telepon/WhatsApp, dan alamat</li>
                            <li><strong>Informasi Transaksi:</strong> Riwayat pembelian, metode pembayaran, dan bukti transfer</li>
                            <li><strong>Informasi Teknis:</strong> Alamat IP, jenis browser, dan data penggunaan website</li>
                            <li><strong>Foto Profil:</strong> Jika Anda memilih untuk mengunggah foto profil</li>
                        </ul>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-ff-dark mb-4">3. Penggunaan Informasi</h2>
                        <p class="text-gray-600 leading-relaxed mb-4">Informasi yang kami kumpulkan digunakan untuk:</p>
                        <ul class="list-disc pl-6 text-gray-600 space-y-2">
                            <li>Memproses pesanan dan transaksi Anda</li>
                            <li>Mengirimkan akun Free Fire yang Anda beli</li>
                            <li>Berkomunikasi dengan Anda mengenai status pesanan</li>
                            <li>Verifikasi akun untuk seller/penjual</li>
                            <li>Meningkatkan layanan dan pengalaman pengguna</li>
                            <li>Mengirim notifikasi penting dan promosi (dengan persetujuan Anda)</li>
                            <li>Mencegah aktivitas penipuan dan penyalahgunaan</li>
                        </ul>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-ff-dark mb-4">4. Keamanan Data</h2>
                        <p class="text-gray-600 leading-relaxed mb-4">
                            Kami menggunakan langkah-langkah keamanan teknis dan organisasi untuk melindungi data Anda:
                        </p>
                        <ul class="list-disc pl-6 text-gray-600 space-y-2">
                            <li>Enkripsi password menggunakan algoritma hashing yang aman</li>
                            <li>Prepared statements untuk mencegah SQL injection</li>
                            <li>Validasi dan sanitasi input untuk semua form</li>
                            <li>Akses terbatas ke data pribadi hanya untuk admin yang berwenang</li>
                            <li>Backup data secara berkala</li>
                        </ul>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-ff-dark mb-4">5. Berbagi Informasi dengan Pihak Ketiga</h2>
                        <p class="text-gray-600 leading-relaxed mb-4">
                            Kami <strong>TIDAK</strong> menjual, memperdagangkan, atau menyewakan informasi pribadi Anda kepada pihak ketiga. 
                            Informasi Anda hanya akan dibagikan dalam kondisi berikut:
                        </p>
                        <ul class="list-disc pl-6 text-gray-600 space-y-2">
                            <li>Dengan persetujuan eksplisit dari Anda</li>
                            <li>Untuk memproses pembayaran melalui gateway pembayaran resmi (DANA, OVO, SeaBank)</li>
                            <li>Jika diwajibkan oleh hukum atau peraturan yang berlaku</li>
                        </ul>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-ff-dark mb-4">6. Cookies</h2>
                        <p class="text-gray-600 leading-relaxed mb-4">
                            Website kami menggunakan cookies untuk menyimpan informasi sesi login Anda dan meningkatkan pengalaman browsing. 
                            Anda dapat menonaktifkan cookies di pengaturan browser, namun ini mungkin mempengaruhi fungsionalitas website.
                        </p>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-ff-dark mb-4">7. Hak Pengguna</h2>
                        <p class="text-gray-600 leading-relaxed mb-4">Anda memiliki hak untuk:</p>
                        <ul class="list-disc pl-6 text-gray-600 space-y-2">
                            <li>Mengakses dan melihat data pribadi Anda</li>
                            <li>Memperbarui atau mengoreksi informasi yang tidak akurat</li>
                            <li>Menghapus akun dan data pribadi Anda</li>
                            <li>Menarik persetujuan penggunaan data</li>
                            <li>Mengajukan keluhan terkait penggunaan data Anda</li>
                        </ul>
                        <p class="text-gray-600 leading-relaxed mt-4">
                            Untuk melaksanakan hak-hak ini, silakan hubungi kami melalui <a href="contact.php" class="text-ff-orange hover:underline">halaman kontak</a>.
                        </p>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-ff-dark mb-4">8. Perubahan Kebijakan Privasi</h2>
                        <p class="text-gray-600 leading-relaxed mb-4">
                            Kami dapat memperbarui kebijakan privasi ini dari waktu ke waktu. Perubahan akan diposting di halaman ini 
                            dengan tanggal "Terakhir diperbarui" yang baru. Kami mendorong Anda untuk meninjau kebijakan ini secara berkala.
                        </p>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-ff-dark mb-4">9. Hubungi Kami</h2>
                        <p class="text-gray-600 leading-relaxed mb-4">
                            Jika Anda memiliki pertanyaan tentang kebijakan privasi ini, silakan hubungi kami:
                        </p>
                        <div class="bg-ff-gray rounded-lg p-6 mt-4">
                            <p class="text-gray-700"><strong>Email:</strong> xyraofficialsupportsup@gmail.com</p>
                            <p class="text-gray-700"><strong>WhatsApp:</strong> +62 895-3258-44493</p>
                            <p class="text-gray-700"><strong>Website:</strong> <a href="contact.php" class="text-ff-orange hover:underline">Halaman Kontak</a></p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-8 border-t border-gray-200 text-center">
                    <p class="text-gray-600 mb-4">Dengan menggunakan layanan kami, Anda menyetujui kebijakan privasi ini.</p>
                    <a href="index.php" class="inline-block bg-ff-orange hover:bg-orange-600 text-white font-bold py-3 px-8 rounded-lg transition">
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-ff-blue to-gray-900 text-white py-8 mt-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <!-- About -->
                <div>
                    <h3 class="text-lg font-bold text-ff-orange mb-3"><?php echo SITE_NAME; ?></h3>
                    <p class="text-gray-300 text-sm leading-relaxed">Marketplace akun Free Fire terpercaya dengan harga terbaik.</p>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-bold mb-3">Menu</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="index.php" class="text-gray-300 hover:text-ff-orange transition">Beranda</a></li>
                        <li><a href="about.php" class="text-gray-300 hover:text-ff-orange transition">Tentang Kami</a></li>
                        <li><a href="contact.php" class="text-gray-300 hover:text-ff-orange transition">Hubungi Kami</a></li>
                    </ul>
                </div>
                
                <!-- Legal -->
                <div>
                    <h4 class="text-lg font-bold mb-3">Legal</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="privacy.php" class="text-gray-300 hover:text-ff-orange transition">Privacy Policy</a></li>
                        <li><a href="disclaimer.php" class="text-gray-300 hover:text-ff-orange transition">Disclaimer</a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-bold mb-3">Kontak</h4>
                    <ul class="space-y-2 text-sm">
                        <li class="text-gray-300">📧 xyraofficialsupportsup@gmail.com</li>
                        <li><a href="https://wa.me/62895325844493" target="_blank" class="text-gray-300 hover:text-ff-orange transition">📱 +62 895-3258-44493</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-700 pt-4 text-center">
                <p class="text-gray-400 text-sm">&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All Rights Reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
