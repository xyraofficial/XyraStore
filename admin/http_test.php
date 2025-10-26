<?php
require_once '../config.php';
require_once '../db.php';

check_admin();

$test_result = null;
$error = '';
$curl_command = '';

function generate_curl_command($url, $method, $headers, $data, $timeout, $verify_ssl) {
    $curl = "curl";
    
    if ($method !== 'GET') {
        $curl .= " -X " . escapeshellarg($method);
    }
    
    $curl .= " " . escapeshellarg($url);
    
    if (!empty($headers)) {
        $header_lines = explode("\n", $headers);
        foreach ($header_lines as $header) {
            $header = trim($header);
            if (!empty($header)) {
                $curl .= " \\\n  -H " . escapeshellarg($header);
            }
        }
    }
    
    if (!empty($data) && in_array($method, ['POST', 'PUT'])) {
        $curl .= " \\\n  -d " . escapeshellarg($data);
    }
    
    $curl .= " \\\n  --max-time " . $timeout;
    
    if (!$verify_ssl) {
        $curl .= " \\\n  --insecure";
    }
    
    return $curl;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_request'])) {
    $url = trim($_POST['url']);
    $method = $_POST['method'];
    $custom_headers = trim($_POST['custom_headers'] ?? '');
    $post_data = trim($_POST['post_data'] ?? '');
    $timeout = (int)$_POST['timeout'];
    $verify_ssl = isset($_POST['verify_ssl']) ? true : false;
    
    $curl_command = generate_curl_command($url, $method, $custom_headers, $post_data, $timeout, $verify_ssl);
    
    if (empty($url)) {
        $error = 'URL tidak boleh kosong!';
    } elseif (!filter_var($url, FILTER_VALIDATE_URL)) {
        $error = 'URL tidak valid!';
    } else {
        $start_time = microtime(true);
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $verify_ssl);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, $verify_ssl ? 2 : 0);
        
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            if (!empty($post_data)) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
            }
        } elseif ($method === 'PUT') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
            if (!empty($post_data)) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
            }
        } elseif ($method === 'DELETE') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
        } elseif ($method === 'HEAD') {
            curl_setopt($ch, CURLOPT_NOBODY, true);
        }
        
        $headers = [];
        if (!empty($custom_headers)) {
            $header_lines = explode("\n", $custom_headers);
            foreach ($header_lines as $header) {
                $header = trim($header);
                if (!empty($header)) {
                    $headers[] = $header;
                }
            }
        }
        if (!empty($headers)) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        }
        
        $response = curl_exec($ch);
        $execution_time = round((microtime(true) - $start_time) * 1000, 2);
        
        if (curl_errno($ch)) {
            $test_result = [
                'success' => false,
                'error' => curl_error($ch),
                'error_code' => curl_errno($ch),
                'execution_time' => $execution_time
            ];
        } else {
            $header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
            $response_headers = substr($response, 0, $header_size);
            $response_body = substr($response, $header_size);
            
            $info = curl_getinfo($ch);
            
            $test_result = [
                'success' => true,
                'status_code' => $info['http_code'],
                'url' => $info['url'],
                'content_type' => $info['content_type'],
                'total_time' => round($info['total_time'] * 1000, 2),
                'download_size' => $info['download_content_length'],
                'response_headers' => $response_headers,
                'response_body' => $response_body,
                'execution_time' => $execution_time
            ];
        }
        
        curl_close($ch);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTTP Request Test - <?php echo SITE_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .code-block {
            background: #1e293b;
            color: #e2e8f0;
            padding: 1rem;
            border-radius: 0.5rem;
            overflow-x: auto;
            font-family: 'Courier New', monospace;
            font-size: 0.875rem;
            line-height: 1.5;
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
    <?php 
    $page_title = 'HTTP Request Test';
    include '../admin_nav.php'; 
    ?>
    
    <div class="container mx-auto px-4 py-8 max-w-7xl">
        <div class="mb-6">
            <h2 class="text-3xl font-bold text-ff-dark">🌐 Test HTTP Request</h2>
            <p class="text-gray-600 mt-2">Uji koneksi HTTP untuk memastikan website Anda tidak memblokir request atau ada masalah lainnya</p>
        </div>
        
        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                ❌ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <!-- Test Form -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <h3 class="text-xl font-bold text-ff-dark mb-4">⚙️ Konfigurasi Request</h3>
            <form method="POST" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-ff-dark font-medium mb-2">URL Target</label>
                        <input type="text" name="url" value="<?php echo isset($_POST['url']) ? htmlspecialchars($_POST['url']) : 'https://www.google.com'; ?>" required
                               placeholder="https://example.com"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                        <p class="text-sm text-gray-500 mt-1">Masukkan URL lengkap yang ingin diuji (termasuk http:// atau https://)</p>
                    </div>
                    
                    <div>
                        <label class="block text-ff-dark font-medium mb-2">HTTP Method</label>
                        <select name="method" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                            <option value="GET" <?php echo (isset($_POST['method']) && $_POST['method'] === 'GET') ? 'selected' : ''; ?>>GET</option>
                            <option value="POST" <?php echo (isset($_POST['method']) && $_POST['method'] === 'POST') ? 'selected' : ''; ?>>POST</option>
                            <option value="PUT" <?php echo (isset($_POST['method']) && $_POST['method'] === 'PUT') ? 'selected' : ''; ?>>PUT</option>
                            <option value="DELETE" <?php echo (isset($_POST['method']) && $_POST['method'] === 'DELETE') ? 'selected' : ''; ?>>DELETE</option>
                            <option value="HEAD" <?php echo (isset($_POST['method']) && $_POST['method'] === 'HEAD') ? 'selected' : ''; ?>>HEAD</option>
                        </select>
                    </div>
                </div>
                
                <div>
                    <label class="block text-ff-dark font-medium mb-2">Custom Headers (Opsional)</label>
                    <textarea name="custom_headers" rows="3"
                              placeholder="Content-Type: application/json&#10;Authorization: Bearer your-token"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange font-mono text-sm"><?php echo isset($_POST['custom_headers']) ? htmlspecialchars($_POST['custom_headers']) : ''; ?></textarea>
                    <p class="text-sm text-gray-500 mt-1">Satu header per baris, format: Header-Name: value</p>
                </div>
                
                <div>
                    <label class="block text-ff-dark font-medium mb-2">POST/PUT Data (Opsional)</label>
                    <textarea name="post_data" rows="3"
                              placeholder='{"key": "value"}'
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange font-mono text-sm"><?php echo isset($_POST['post_data']) ? htmlspecialchars($_POST['post_data']) : ''; ?></textarea>
                    <p class="text-sm text-gray-500 mt-1">Data yang akan dikirim untuk POST/PUT request (JSON, form data, dll)</p>
                </div>
                
                <div>
                    <label class="block text-ff-dark font-medium mb-2">Timeout (detik)</label>
                    <input type="number" name="timeout" min="1" max="60" value="<?php echo isset($_POST['timeout']) ? (int)$_POST['timeout'] : 10; ?>"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-ff-orange">
                    <p class="text-sm text-gray-500 mt-1">Batas waktu maksimal untuk request (1-60 detik)</p>
                </div>
                
                <div class="bg-yellow-50 border border-yellow-300 rounded-lg p-4">
                    <label class="flex items-start cursor-pointer">
                        <input type="checkbox" name="verify_ssl" value="1" <?php echo (isset($_POST['verify_ssl']) || !isset($_POST['test_request'])) ? 'checked' : ''; ?>
                               class="mt-1 mr-3 w-5 h-5 text-ff-orange focus:ring-ff-orange">
                        <div>
                            <span class="font-medium text-ff-dark">🔒 Verify SSL Certificate</span>
                            <p class="text-sm text-gray-600 mt-1">
                                Dicentang (recommended): Tool akan memverifikasi SSL certificate dan mendeteksi certificate errors.<br>
                                Tidak dicentang: Tool akan mengabaikan SSL errors - hanya gunakan untuk debugging self-signed certificates.
                            </p>
                        </div>
                    </label>
                </div>
                
                <button type="submit" name="test_request"
                        class="w-full bg-ff-orange hover:bg-orange-600 text-white font-bold py-3 px-6 rounded-lg transition transform hover:scale-105">
                    🚀 Kirim Request
                </button>
            </form>
        </div>
        
        <!-- Quick Templates -->
        <div class="bg-gradient-to-r from-purple-50 to-pink-50 border border-purple-200 rounded-xl p-6 mb-6">
            <h3 class="text-xl font-bold text-ff-dark mb-3">⚡ Quick Templates</h3>
            <p class="text-gray-600 mb-4">Klik salah satu template untuk mengisi form otomatis:</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <button onclick="loadTemplate('gemini')" class="bg-white hover:bg-purple-50 border border-purple-300 text-ff-dark font-semibold py-3 px-4 rounded-lg transition text-left">
                    <div class="text-lg mb-1">🤖 Gemini API</div>
                    <div class="text-xs text-gray-600">Test Google Gemini AI</div>
                </button>
                <button onclick="loadTemplate('webhook')" class="bg-white hover:bg-blue-50 border border-blue-300 text-ff-dark font-semibold py-3 px-4 rounded-lg transition text-left">
                    <div class="text-lg mb-1">🔔 Webhook Test</div>
                    <div class="text-xs text-gray-600">Test webhook.site</div>
                </button>
                <button onclick="loadTemplate('json')" class="bg-white hover:bg-green-50 border border-green-300 text-ff-dark font-semibold py-3 px-4 rounded-lg transition text-left">
                    <div class="text-lg mb-1">📦 JSON API</div>
                    <div class="text-xs text-gray-600">Test JSONPlaceholder</div>
                </button>
            </div>
        </div>
        
        <!-- Generated CURL Command -->
        <?php if (!empty($curl_command)): ?>
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-ff-dark">🔧 Generated CURL Command</h3>
                <button onclick="copyCurl()" class="bg-ff-orange hover:bg-orange-600 text-white font-semibold py-2 px-4 rounded-lg transition text-sm">
                    📋 Copy
                </button>
            </div>
            <div class="code-block" id="curl-command">
                <pre><?php echo htmlspecialchars($curl_command); ?></pre>
            </div>
            <p class="text-sm text-gray-600 mt-3">💡 Anda bisa copy command di atas dan jalankan langsung di terminal untuk testing manual</p>
        </div>
        <?php endif; ?>
        
        <!-- Test Results -->
        <?php if ($test_result): ?>
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-xl font-bold text-ff-dark mb-4">📊 Hasil Test</h3>
                
                <?php if ($test_result['success']): ?>
                    <!-- Success Info -->
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
                        ✅ Request berhasil dikirim!
                    </div>
                    
                    <!-- Status Overview -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                        <div class="bg-blue-50 rounded-lg p-4 text-center border border-blue-200">
                            <div class="text-3xl font-bold <?php echo ($test_result['status_code'] >= 200 && $test_result['status_code'] < 300) ? 'text-green-600' : (($test_result['status_code'] >= 300 && $test_result['status_code'] < 400) ? 'text-yellow-600' : 'text-red-600'); ?>">
                                <?php echo $test_result['status_code']; ?>
                            </div>
                            <div class="text-sm text-gray-600 mt-1">HTTP Status</div>
                        </div>
                        
                        <div class="bg-purple-50 rounded-lg p-4 text-center border border-purple-200">
                            <div class="text-3xl font-bold text-purple-600"><?php echo $test_result['total_time']; ?>ms</div>
                            <div class="text-sm text-gray-600 mt-1">Response Time</div>
                        </div>
                        
                        <div class="bg-orange-50 rounded-lg p-4 text-center border border-orange-200">
                            <div class="text-2xl font-bold text-orange-600"><?php echo $test_result['content_type'] ?: 'N/A'; ?></div>
                            <div class="text-sm text-gray-600 mt-1">Content Type</div>
                        </div>
                        
                        <div class="bg-green-50 rounded-lg p-4 text-center border border-green-200">
                            <div class="text-3xl font-bold text-green-600">
                                <?php 
                                $size = $test_result['download_size'];
                                if ($size > 0) {
                                    echo $size > 1024 ? round($size/1024, 2) . 'KB' : $size . 'B';
                                } else {
                                    echo 'N/A';
                                }
                                ?>
                            </div>
                            <div class="text-sm text-gray-600 mt-1">Response Size</div>
                        </div>
                    </div>
                    
                    <!-- Final URL -->
                    <div class="mb-4">
                        <h4 class="font-bold text-ff-dark mb-2">🔗 Final URL (setelah redirect):</h4>
                        <div class="code-block break-all"><?php echo htmlspecialchars($test_result['url']); ?></div>
                    </div>
                    
                    <!-- Response Headers -->
                    <div class="mb-4">
                        <h4 class="font-bold text-ff-dark mb-2">📋 Response Headers:</h4>
                        <div class="code-block">
                            <pre><?php echo htmlspecialchars($test_result['response_headers']); ?></pre>
                        </div>
                    </div>
                    
                    <!-- Response Body -->
                    <div class="mb-4">
                        <h4 class="font-bold text-ff-dark mb-2">📄 Response Body:</h4>
                        <div class="code-block max-h-96 overflow-y-auto">
                            <pre><?php 
                            $body = $test_result['response_body'];
                            if (strlen($body) > 10000) {
                                echo htmlspecialchars(substr($body, 0, 10000)) . "\n\n... (response dipotong, total: " . strlen($body) . " karakter)";
                            } else {
                                echo htmlspecialchars($body);
                            }
                            ?></pre>
                        </div>
                    </div>
                    
                    <!-- Interpretation -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <h4 class="font-bold text-ff-dark mb-2">💡 Interpretasi:</h4>
                        <ul class="list-disc list-inside space-y-1 text-gray-700">
                            <?php if ($test_result['status_code'] >= 200 && $test_result['status_code'] < 300): ?>
                                <li class="text-green-600 font-semibold">✅ Status 2xx: Request berhasil! Website tidak memblokir permintaan.</li>
                            <?php elseif ($test_result['status_code'] >= 300 && $test_result['status_code'] < 400): ?>
                                <li class="text-yellow-600 font-semibold">⚠️ Status 3xx: Redirect - Request diterima tapi dialihkan ke URL lain.</li>
                            <?php elseif ($test_result['status_code'] >= 400 && $test_result['status_code'] < 500): ?>
                                <li class="text-orange-600 font-semibold">⚠️ Status 4xx: Client Error - Ada masalah dengan request (URL salah, unauthorized, dll).</li>
                            <?php else: ?>
                                <li class="text-red-600 font-semibold">❌ Status 5xx: Server Error - Server target mengalami masalah.</li>
                            <?php endif; ?>
                            
                            <?php if ($test_result['total_time'] < 1000): ?>
                                <li class="text-green-600">✅ Response time baik (&lt;1 detik)</li>
                            <?php elseif ($test_result['total_time'] < 3000): ?>
                                <li class="text-yellow-600">⚠️ Response time sedang (1-3 detik)</li>
                            <?php else: ?>
                                <li class="text-red-600">❌ Response time lambat (&gt;3 detik)</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    
                <?php else: ?>
                    <!-- Error Info -->
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                        ❌ Request gagal!
                    </div>
                    
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                        <h4 class="font-bold text-red-800 mb-2">🚫 Error Details:</h4>
                        <p class="text-red-700 mb-2"><strong>Error Code:</strong> <?php echo $test_result['error_code']; ?></p>
                        <p class="text-red-700 mb-2"><strong>Error Message:</strong> <?php echo htmlspecialchars($test_result['error']); ?></p>
                        <p class="text-gray-600"><strong>Execution Time:</strong> <?php echo $test_result['execution_time']; ?>ms</p>
                    </div>
                    
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <h4 class="font-bold text-ff-dark mb-2">💡 Kemungkinan Penyebab:</h4>
                        <ul class="list-disc list-inside space-y-1 text-gray-700">
                            <li>🔒 Website target memblokir request dari server Anda</li>
                            <li>🌐 Masalah koneksi internet atau DNS</li>
                            <li>⏱️ Request timeout (melebihi batas waktu yang ditentukan)</li>
                            <li>🔐 SSL/TLS certificate error</li>
                            <li>🚫 Firewall atau security setting memblokir akses</li>
                            <li>❌ URL salah atau tidak dapat diakses</li>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <!-- Info Panel -->
        <div class="bg-gradient-to-r from-blue-50 to-purple-50 border border-blue-200 rounded-xl p-6 mt-6">
            <h3 class="text-lg font-bold text-ff-dark mb-3">ℹ️ Informasi Penting</h3>
            <ul class="space-y-2 text-gray-700">
                <li class="flex items-start">
                    <span class="text-ff-orange mr-2">•</span>
                    <span>Tool ini berguna untuk menguji apakah server Anda bisa mengirim HTTP request ke website lain</span>
                </li>
                <li class="flex items-start">
                    <span class="text-ff-orange mr-2">•</span>
                    <span>Gunakan ini untuk debugging webhook, API calls, atau integrasi third-party</span>
                </li>
                <li class="flex items-start">
                    <span class="text-ff-orange mr-2">•</span>
                    <span>Jika request terus gagal ke website tertentu, mungkin IP server Anda diblokir atau ada firewall issue</span>
                </li>
                <li class="flex items-start">
                    <span class="text-ff-orange mr-2">•</span>
                    <span>Status code 2xx = sukses, 3xx = redirect, 4xx = client error, 5xx = server error</span>
                </li>
            </ul>
        </div>
    </div>
    
    <script>
    function copyCurl() {
        const curlText = document.getElementById('curl-command').innerText;
        navigator.clipboard.writeText(curlText).then(() => {
            alert('✅ CURL command berhasil di-copy ke clipboard!');
        }).catch(err => {
            alert('❌ Gagal copy: ' + err);
        });
    }
    
    function loadTemplate(type) {
        const form = document.querySelector('form');
        const urlInput = form.querySelector('input[name="url"]');
        const methodSelect = form.querySelector('select[name="method"]');
        const headersTextarea = form.querySelector('textarea[name="custom_headers"]');
        const dataTextarea = form.querySelector('textarea[name="post_data"]');
        const timeoutInput = form.querySelector('input[name="timeout"]');
        
        if (type === 'gemini') {
            urlInput.value = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent';
            methodSelect.value = 'POST';
            headersTextarea.value = 'x-goog-api-key: YOUR_GEMINI_API_KEY_HERE\nContent-Type: application/json';
            dataTextarea.value = JSON.stringify({
                "contents": [{
                    "parts": [{
                        "text": "Explain how AI works in a few words"
                    }]
                }]
            }, null, 2);
            timeoutInput.value = 30;
            alert('⚠️ Template Gemini API telah dimuat!\n\nJangan lupa ganti YOUR_GEMINI_API_KEY_HERE dengan API key Anda di field Custom Headers.\n\nAnda bisa dapatkan API key gratis di: https://aistudio.google.com/app/apikey');
        } else if (type === 'webhook') {
            urlInput.value = 'https://webhook.site/unique-id-here';
            methodSelect.value = 'POST';
            headersTextarea.value = 'Content-Type: application/json';
            dataTextarea.value = JSON.stringify({
                "event": "test",
                "timestamp": new Date().toISOString(),
                "message": "Test webhook from HTTP Test Tool"
            }, null, 2);
            timeoutInput.value = 10;
        } else if (type === 'json') {
            urlInput.value = 'https://jsonplaceholder.typicode.com/posts';
            methodSelect.value = 'POST';
            headersTextarea.value = 'Content-Type: application/json';
            dataTextarea.value = JSON.stringify({
                "title": "Test Post",
                "body": "This is a test post from HTTP Test Tool",
                "userId": 1
            }, null, 2);
            timeoutInput.value = 10;
        }
        
        window.scrollTo({ top: 0, behavior: 'smooth' });
        urlInput.focus();
    }
    </script>
</body>
</html>
