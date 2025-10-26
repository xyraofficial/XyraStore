<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disclaimer - <?php echo SITE_NAME; ?></title>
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
                    <h1 class="text-4xl font-bold text-ff-dark mb-4">⚠️ Disclaimer</h1>
                    <p class="text-gray-600">Harap baca dengan seksama sebelum menggunakan layanan kami</p>
                </div>

                <div class="bg-yellow-50 border-l-4 border-yellow-500 p-6 mb-8">
                    <p class="text-yellow-800 font-semibold">
                        ⚠️ PENTING: Dengan menggunakan layanan <?php echo SITE_NAME; ?>, Anda menyetujui semua ketentuan dalam disclaimer ini.
                    </p>
                </div>

                <div class="prose max-w-none">
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-ff-dark mb-4">1. Disclaimer Umum</h2>
                        <p class="text-gray-600 leading-relaxed mb-4">
                            <?php echo SITE_NAME; ?> adalah platform jual beli akun Free Fire yang dikelola secara independen dan 
                            <strong>TIDAK berafiliasi resmi</strong> dengan Garena Free Fire, Garena International, atau pihak pengembang game Free Fire.
                        </p>
                        <p class="text-gray-600 leading-relaxed mb-4">
                            Semua merek dagang, logo, dan nama produk yang disebutkan di website ini adalah milik masing-masing pemiliknya 
                            dan hanya digunakan untuk tujuan identifikasi.
                        </p>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-ff-dark mb-4">2. Risiko Transaksi</h2>
                        <p class="text-gray-600 leading-relaxed mb-4">
                            Membeli atau menjual akun game merupakan aktivitas yang memiliki risiko. Dengan menggunakan layanan kami, 
                            Anda memahami dan menerima risiko berikut:
                        </p>
                        <ul class="list-disc pl-6 text-gray-600 space-y-2">
                            <li>Akun dapat di-banned oleh Garena jika melanggar Terms of Service mereka</li>
                            <li>Perubahan kebijakan dari pengembang game dapat mempengaruhi status akun</li>
                            <li>Risiko kehilangan akses jika terjadi pelanggaran keamanan</li>
                            <li>Fluktuasi nilai akun seiring waktu</li>
                        </ul>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-ff-dark mb-4">3. Keakuratan Informasi</h2>
                        <p class="text-gray-600 leading-relaxed mb-4">
                            Kami berusaha memberikan informasi yang akurat mengenai produk yang dijual, namun:
                        </p>
                        <ul class="list-disc pl-6 text-gray-600 space-y-2">
                            <li>Deskripsi produk dapat berubah tanpa pemberitahuan sebelumnya</li>
                            <li>Gambar produk bersifat ilustrasi dan mungkin tidak 100% identik dengan akun sebenarnya</li>
                            <li>Kami tidak bertanggung jawab atas kesalahan ketik atau informasi yang ketinggalan zaman</li>
                            <li>Spesifikasi akun (skin, level, diamond, dll) dapat berubah hingga transaksi selesai</li>
                        </ul>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-ff-dark mb-4">4. Kebijakan No Refund</h2>
                        <div class="bg-red-50 border-l-4 border-red-500 p-6 mb-4">
                            <p class="text-red-800 font-semibold mb-2">
                                ⛔ TIDAK ADA PENGEMBALIAN DANA (NO REFUND)
                            </p>
                            <p class="text-red-700 text-sm">
                                Setelah akun dikirimkan dan Anda dapat login, kami tidak menerima permintaan pengembalian dana 
                                dalam kondisi apapun. Pastikan Anda benar-benar yakin sebelum melakukan pembelian.
                            </p>
                        </div>
                        <p class="text-gray-600 leading-relaxed mb-4">Pengecualian:</p>
                        <ul class="list-disc pl-6 text-gray-600 space-y-2">
                            <li>Akun tidak dapat diakses sama sekali (password salah/tidak bisa login)</li>
                            <li>Spesifikasi akun sangat berbeda dari deskripsi (misal: beda 50+ level)</li>
                            <li>Kesalahan teknis dari pihak kami yang terbukti</li>
                        </ul>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-ff-dark mb-4">5. Tanggung Jawab Pembeli</h2>
                        <p class="text-gray-600 leading-relaxed mb-4">Sebagai pembeli, Anda bertanggung jawab untuk:</p>
                        <ul class="list-disc pl-6 text-gray-600 space-y-2">
                            <li>Membaca deskripsi produk dengan teliti sebelum membeli</li>
                            <li>Segera mengganti password dan data keamanan akun setelah menerima</li>
                            <li>Tidak membagikan informasi akun kepada pihak lain</li>
                            <li>Menggunakan akun sesuai dengan Terms of Service game Free Fire</li>
                            <li>Memverifikasi detail akun segera setelah menerima</li>
                        </ul>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-ff-dark mb-4">6. Tanggung Jawab Penjual</h2>
                        <p class="text-gray-600 leading-relaxed mb-4">Sebagai penjual, Anda bertanggung jawab untuk:</p>
                        <ul class="list-disc pl-6 text-gray-600 space-y-2">
                            <li>Memberikan informasi akun yang akurat dan jujur</li>
                            <li>Memastikan akun dapat diakses dan tidak dalam status banned</li>
                            <li>Tidak menjual akun yang sudah dijual kepada pihak lain</li>
                            <li>Memberikan semua informasi akun yang diperlukan (email, password, dll)</li>
                            <li>Tidak mencoba mengakses kembali akun yang sudah terjual</li>
                        </ul>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-ff-dark mb-4">7. Batasan Tanggung Jawab</h2>
                        <p class="text-gray-600 leading-relaxed mb-4">
                            <?php echo SITE_NAME; ?> dan pengelolanya TIDAK bertanggung jawab atas:
                        </p>
                        <ul class="list-disc pl-6 text-gray-600 space-y-2">
                            <li>Kerugian finansial atau non-finansial dari penggunaan layanan kami</li>
                            <li>Akun yang di-banned oleh Garena Free Fire setelah transaksi selesai</li>
                            <li>Sengketa antara pembeli dan penjual di luar platform kami</li>
                            <li>Kehilangan data atau akses akun karena kelalaian pengguna</li>
                            <li>Perubahan kebijakan dari Garena Free Fire yang mempengaruhi akun</li>
                            <li>Gangguan layanan karena masalah teknis di luar kendali kami</li>
                        </ul>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-ff-dark mb-4">8. Penangguhan dan Pembatasan Akun</h2>
                        <p class="text-gray-600 leading-relaxed mb-4">
                            Kami berhak untuk menangguhkan, membatasi (mute/ban), atau menghapus akun pengguna yang:
                        </p>
                        <ul class="list-disc pl-6 text-gray-600 space-y-2">
                            <li>Melakukan penipuan atau aktivitas mencurigakan</li>
                            <li>Melanggar ketentuan layanan kami</li>
                            <li>Memberikan informasi palsu</li>
                            <li>Melakukan spam atau penyalahgunaan sistem</li>
                            <li>Bersikap kasar atau tidak sopan kepada admin atau pengguna lain</li>
                        </ul>
                        <p class="text-gray-600 leading-relaxed mt-4">
                            Keputusan admin bersifat final dan tidak dapat diganggu gugat.
                        </p>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-ff-dark mb-4">9. Perubahan Ketentuan</h2>
                        <p class="text-gray-600 leading-relaxed mb-4">
                            Kami berhak mengubah disclaimer ini kapan saja tanpa pemberitahuan sebelumnya. 
                            Perubahan akan berlaku segera setelah dipublikasikan di halaman ini.
                        </p>
                        <p class="text-gray-600 leading-relaxed mb-4">
                            Dengan terus menggunakan layanan kami setelah perubahan, Anda dianggap menyetujui ketentuan yang baru.
                        </p>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-ff-dark mb-4">10. Hukum yang Berlaku</h2>
                        <p class="text-gray-600 leading-relaxed mb-4">
                            Disclaimer ini tunduk dan ditafsirkan sesuai dengan hukum Republik Indonesia. 
                            Setiap sengketa yang timbul akan diselesaikan melalui musyawarah atau jalur hukum yang berlaku di Indonesia.
                        </p>
                    </div>

                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-ff-dark mb-4">11. Kontak</h2>
                        <p class="text-gray-600 leading-relaxed mb-4">
                            Jika Anda memiliki pertanyaan tentang disclaimer ini, silakan hubungi kami:
                        </p>
                        <div class="bg-ff-gray rounded-lg p-6 mt-4">
                            <p class="text-gray-700"><strong>Email:</strong> xyraofficialsupportsup@gmail.com</p>
                            <p class="text-gray-700"><strong>WhatsApp:</strong> +62 895-3258-44493</p>
                            <p class="text-gray-700"><strong>Website:</strong> <a href="contact.php" class="text-ff-orange hover:underline">Halaman Kontak</a></p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-8 border-t border-gray-200">
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-6 mb-6">
                        <p class="text-blue-800 font-semibold mb-2">
                            ✅ Dengan menggunakan layanan <?php echo SITE_NAME; ?>, Anda menyatakan bahwa:
                        </p>
                        <ul class="list-disc pl-6 text-blue-700 text-sm space-y-1">
                            <li>Anda telah membaca, memahami, dan menyetujui disclaimer ini</li>
                            <li>Anda berusia minimal 17 tahun atau mendapat izin dari orang tua/wali</li>
                            <li>Anda memahami risiko dalam jual beli akun game</li>
                            <li>Anda akan menggunakan layanan kami dengan itikad baik</li>
                        </ul>
                    </div>
                    
                    <div class="text-center">
                        <a href="index.php" class="inline-block bg-ff-orange hover:bg-orange-600 text-white font-bold py-3 px-8 rounded-lg transition">
                            Saya Mengerti & Setuju
                        </a>
                    </div>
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
