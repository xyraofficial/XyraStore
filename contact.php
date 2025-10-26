<?php
require_once 'config.php';
require_once 'db.php';

$user_data = null;
if (isset($_SESSION['user_id'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user_data = $stmt->fetch();
    } catch (PDOException $e) {
        $user_data = null;
    }
}


$whatsapp_number = '62895325844493';
$admin_email = 'xyraofficialsupportsup@gmail.com';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami - <?php echo SITE_NAME; ?></title>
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
        <div class="max-w-5xl mx-auto">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-ff-dark mb-4">📞 Hubungi Kami</h1>
                <p class="text-gray-600 text-lg">Kami siap membantu Anda 24/7. Pilih metode komunikasi yang Anda inginkan.</p>
            </div>

            <!-- Admin Info Card -->
            <div class="bg-gradient-to-r from-ff-blue to-ff-orange rounded-2xl shadow-2xl p-8 mb-8 text-white">
                <div class="flex flex-col md:flex-row items-center gap-6">
                    <div class="flex-shrink-0">
                        <div class="w-24 h-24 rounded-full bg-white flex items-center justify-center text-ff-orange font-bold text-3xl shadow-lg">
                            XO
                        </div>
                    </div>
                    <div class="text-center md:text-left flex-1">
                        <h3 class="text-2xl font-bold mb-2">Xyra Official Support</h3>
                        <p class="text-white/90 mb-1">
                            <span class="inline-block bg-white/20 px-3 py-1 rounded-full text-sm font-semibold">👑 Administrator</span>
                        </p>
                        <p class="text-white/80 text-sm">xyraofficialsupportsup@gmail.com</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- WhatsApp Support -->
                <div class="bg-white rounded-2xl shadow-xl p-8">
                    <div class="text-center mb-6">
                        <div class="w-20 h-20 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-ff-dark mb-2">WhatsApp Support</h3>
                        <p class="text-gray-600">Chat langsung dengan admin via WhatsApp</p>
                    </div>

                    <form id="whatsappForm" class="space-y-4">
                        <div>
                            <label class="block text-ff-dark font-medium mb-2">Nama Anda</label>
                            <input type="text" id="wa_name" value="<?php echo $user_data ? htmlspecialchars($user_data['full_name'] ?: $user_data['username']) : ''; ?>" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                                   placeholder="Masukkan nama Anda">
                        </div>

                        <div>
                            <label class="block text-ff-dark font-medium mb-2">Pilih Topik</label>
                            <select id="wa_topic" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                <option value="Pertanyaan Produk">Pertanyaan Produk</option>
                                <option value="Status Pesanan">Status Pesanan</option>
                                <option value="Pembayaran">Masalah Pembayaran</option>
                                <option value="Verifikasi Akun">Verifikasi Akun</option>
                                <option value="Komplain">Komplain</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-ff-dark font-medium mb-2">Pesan Anda</label>
                            <textarea id="wa_message" rows="4" required
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                                      placeholder="Tulis pesan Anda di sini..."></textarea>
                        </div>

                        <button type="button" onclick="sendWhatsApp()" 
                                class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-4 px-4 rounded-lg transition duration-200 transform hover:scale-105">
                            📱 Kirim via WhatsApp
                        </button>
                    </form>
                </div>

                <!-- Email Support -->
                <div class="bg-white rounded-2xl shadow-xl p-8">
                    <div class="text-center mb-6">
                        <div class="w-20 h-20 bg-ff-orange rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-ff-dark mb-2">Email Support</h3>
                        <p class="text-gray-600">Kirim email kepada tim support kami</p>
                    </div>

                    <form id="emailForm" class="space-y-4">
                        <div>
                            <label class="block text-ff-dark font-medium mb-2">Nama Anda</label>
                            <input type="text" id="email_name" value="<?php echo $user_data ? htmlspecialchars($user_data['full_name'] ?: $user_data['username']) : ''; ?>" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange"
                                   placeholder="Masukkan nama Anda">
                        </div>

                        <div>
                            <label class="block text-ff-dark font-medium mb-2">Email Anda</label>
                            <input type="email" id="email_address" value="<?php echo $user_data ? htmlspecialchars($user_data['email']) : ''; ?>" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange"
                                   placeholder="email@example.com">
                        </div>

                        <div>
                            <label class="block text-ff-dark font-medium mb-2">Subjek</label>
                            <select id="email_subject" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                                <option value="Pertanyaan Produk">Pertanyaan Produk</option>
                                <option value="Status Pesanan">Status Pesanan</option>
                                <option value="Masalah Pembayaran">Masalah Pembayaran</option>
                                <option value="Request Verifikasi Akun">Request Verifikasi Akun</option>
                                <option value="Komplain">Komplain</option>
                                <option value="Saran dan Masukan">Saran dan Masukan</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-ff-dark font-medium mb-2">Pesan Anda</label>
                            <textarea id="email_message" rows="4" required
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange"
                                      placeholder="Tulis pesan Anda di sini..."></textarea>
                        </div>

                        <button type="button" onclick="sendEmail()" 
                                class="w-full bg-ff-orange hover:bg-orange-600 text-white font-bold py-4 px-4 rounded-lg transition duration-200 transform hover:scale-105">
                            ✉️ Kirim via Email
                        </button>
                    </form>
                </div>
            </div>

            <!-- Quick Info -->
            <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                    <div class="text-4xl mb-3">⏰</div>
                    <h4 class="font-bold text-ff-dark mb-2">Jam Operasional</h4>
                    <p class="text-gray-600 text-sm">24/7 - Siap Melayani Anda</p>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                    <div class="text-4xl mb-3">⚡</div>
                    <h4 class="font-bold text-ff-dark mb-2">Respon Cepat</h4>
                    <p class="text-gray-600 text-sm">Balasan dalam 1-3 Jam</p>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                    <div class="text-4xl mb-3">🔒</div>
                    <h4 class="font-bold text-ff-dark mb-2">Privasi Terjamin</h4>
                    <p class="text-gray-600 text-sm">Data Anda Aman Bersama Kami</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function sendWhatsApp() {
            const name = document.getElementById('wa_name').value.trim();
            const topic = document.getElementById('wa_topic').value;
            const message = document.getElementById('wa_message').value.trim();
            
            if (!name || !message) {
                alert('Mohon isi semua field!');
                return;
            }

            const fullMessage = `Halo Admin <?php echo SITE_NAME; ?>!

Nama: ${name}
Topik: ${topic}

Pesan:
${message}

Terima kasih!`;

            const encodedMessage = encodeURIComponent(fullMessage);
            const whatsappUrl = `https://wa.me/<?php echo $whatsapp_number; ?>?text=${encodedMessage}`;
            
            window.open(whatsappUrl, '_blank');
        }

        function sendEmail() {
            const name = document.getElementById('email_name').value.trim();
            const email = document.getElementById('email_address').value.trim();
            const subject = document.getElementById('email_subject').value;
            const message = document.getElementById('email_message').value.trim();
            
            if (!name || !email || !message) {
                alert('Mohon isi semua field!');
                return;
            }

            const emailBody = `Nama: ${name}
Email: ${email}

Pesan:
${message}

---
Dikirim dari halaman Contact - <?php echo SITE_NAME; ?>`;

            const mailtoUrl = `mailto:<?php echo $admin_email; ?>?subject=${encodeURIComponent(subject + ' - ' + name)}&body=${encodeURIComponent(emailBody)}`;
            
            window.location.href = mailtoUrl;
        }
    </script>
</body>
</html>
