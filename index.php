<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo SQL Injection - PHP & MySQL</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-purple-600 via-blue-600 to-indigo-700 min-h-screen">
    <div class="container mx-auto px-4 py-12">
        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-5xl font-bold text-white mb-4">🔐 Demo SQL Injection</h1>
            <p class="text-xl text-white opacity-90">Pelajari Perbedaan Kode Vulnerable vs Secure</p>
        </div>

        <!-- Main Content -->
        <div class="max-w-5xl mx-auto grid md:grid-cols-2 gap-8">
            
            <!-- Card Vulnerable -->
            <div class="bg-white rounded-xl shadow-2xl overflow-hidden transform hover:scale-105 transition duration-300">
                <div class="bg-red-500 px-6 py-4">
                    <h2 class="text-2xl font-bold text-white flex items-center">
                        <span class="mr-2">⚠️</span> Login Vulnerable
                    </h2>
                </div>
                <div class="p-6">
                    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4">
                        <p class="text-red-800 font-semibold">RENTAN SQL INJECTION</p>
                    </div>
                    
                    <h3 class="font-bold text-gray-800 mb-3">⚡ Karakteristik:</h3>
                    <ul class="space-y-2 mb-6">
                        <li class="flex items-start">
                            <span class="text-red-500 mr-2">✗</span>
                            <span class="text-gray-700">Query SQL langsung tanpa prepared statement</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-red-500 mr-2">✗</span>
                            <span class="text-gray-700">Input pengguna tidak di-sanitasi</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-red-500 mr-2">✗</span>
                            <span class="text-gray-700">Dapat di-bypass dengan SQL injection</span>
                        </li>
                    </ul>

                    <div class="bg-yellow-50 border border-yellow-300 rounded-lg p-3 mb-4">
                        <p class="text-sm text-yellow-800 font-semibold mb-2">💡 Payload untuk Testing:</p>
                        <code class="text-xs bg-white px-2 py-1 rounded block mb-1 text-red-600">admin' OR '1'='1</code>
                        <code class="text-xs bg-white px-2 py-1 rounded block text-red-600">admin'--</code>
                    </div>

                    <a href="login_vulnerable.php" 
                       class="block w-full bg-red-500 hover:bg-red-600 text-white text-center font-bold py-3 px-4 rounded-lg transition duration-200">
                        Coba Sekarang →
                    </a>
                </div>
            </div>

            <!-- Card Secure -->
            <div class="bg-white rounded-xl shadow-2xl overflow-hidden transform hover:scale-105 transition duration-300">
                <div class="bg-green-500 px-6 py-4">
                    <h2 class="text-2xl font-bold text-white flex items-center">
                        <span class="mr-2">✅</span> Login Secure
                    </h2>
                </div>
                <div class="p-6">
                    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-4">
                        <p class="text-green-800 font-semibold">AMAN DARI SQL INJECTION</p>
                    </div>
                    
                    <h3 class="font-bold text-gray-800 mb-3">🛡️ Karakteristik:</h3>
                    <ul class="space-y-2 mb-6">
                        <li class="flex items-start">
                            <span class="text-green-500 mr-2">✓</span>
                            <span class="text-gray-700">Menggunakan prepared statement</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-500 mr-2">✓</span>
                            <span class="text-gray-700">Parameter terpisah dari query</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-500 mr-2">✓</span>
                            <span class="text-gray-700">Injection payload dianggap string biasa</span>
                        </li>
                    </ul>

                    <div class="bg-blue-50 border border-blue-300 rounded-lg p-3 mb-4">
                        <p class="text-sm text-blue-800 font-semibold mb-2">👤 Kredensial Valid:</p>
                        <code class="text-xs bg-white px-2 py-1 rounded block mb-1">admin / admin123</code>
                        <code class="text-xs bg-white px-2 py-1 rounded block">user1 / password1</code>
                    </div>

                    <a href="login_secure.php" 
                       class="block w-full bg-green-500 hover:bg-green-600 text-white text-center font-bold py-3 px-4 rounded-lg transition duration-200">
                        Coba Sekarang →
                    </a>
                </div>
            </div>
        </div>

        <!-- Info Section -->
        <div class="max-w-5xl mx-auto mt-12 bg-white rounded-xl shadow-2xl p-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">📚 Apa itu SQL Injection?</h2>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">🎯 Definisi</h3>
                    <p class="text-gray-700 leading-relaxed">
                        SQL Injection adalah teknik serangan di mana penyerang menyisipkan kode SQL berbahaya 
                        melalui input aplikasi untuk mengakses atau memanipulasi database tanpa izin.
                    </p>
                </div>
                
                <div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">💥 Dampak</h3>
                    <ul class="space-y-2 text-gray-700">
                        <li>• Bypass autentikasi login</li>
                        <li>• Pencurian data sensitif</li>
                        <li>• Modifikasi/penghapusan data</li>
                        <li>• Akses penuh ke sistem</li>
                    </ul>
                </div>
            </div>

            <div class="mt-6 bg-gradient-to-r from-purple-100 to-blue-100 rounded-lg p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-3">🔧 Cara Pencegahan</h3>
                <div class="grid md:grid-cols-3 gap-4 text-sm">
                    <div class="bg-white rounded-lg p-4">
                        <p class="font-bold text-purple-600 mb-2">1. Prepared Statements</p>
                        <p class="text-gray-700">Gunakan parameterized queries untuk memisahkan kode SQL dari data</p>
                    </div>
                    <div class="bg-white rounded-lg p-4">
                        <p class="font-bold text-blue-600 mb-2">2. Input Validation</p>
                        <p class="text-gray-700">Validasi semua input dari pengguna sebelum diproses</p>
                    </div>
                    <div class="bg-white rounded-lg p-4">
                        <p class="font-bold text-indigo-600 mb-2">3. Least Privilege</p>
                        <p class="text-gray-700">Batasi hak akses database user sesuai kebutuhan</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-12 text-white">
            <p class="opacity-90">© 2024 Demo SQL Injection | Untuk Tujuan Edukasi</p>
        </div>
    </div>
</body>
</html>