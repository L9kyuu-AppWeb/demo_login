<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Berhasil Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-500 to-purple-600 min-h-screen">
    <?php
    include_once 'config.php';
    session_start();
    
    // Cek apakah user sudah login
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php");
        exit();
    }
    
    $login_type = $_SESSION['login_type'];
    $bg_color = $login_type == 'vulnerable' ? 'bg-red-500' : 'bg-green-500';
    $hover_color = $login_type == 'vulnerable' ? 'hover:bg-red-600' : 'hover:bg-green-600';
    $text_color = $login_type == 'vulnerable' ? 'text-red-600' : 'text-green-600';
    $border_color = $login_type == 'vulnerable' ? 'border-red-500' : 'border-green-500';
    ?>

    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
                    <p class="text-gray-600">Selamat datang kembali!</p>
                </div>
                <div>
                    <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-lg font-semibold transition duration-200">
                        Logout
                    </a>
                </div>
            </div>
        </div>

        <!-- Status Login -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <div class="<?php echo $bg_color; ?> text-white px-4 py-3 rounded-lg mb-6 text-center font-bold">
                <?php 
                if ($login_type == 'vulnerable') {
                    echo '⚠️ Login via VULNERABLE PAGE';
                } else {
                    echo '✅ Login via SECURE PAGE';
                }
                ?>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <!-- Info User -->
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">👤 Informasi User</h2>
                    <div class="space-y-3">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-gray-600 text-sm mb-1">User ID</p>
                            <p class="font-bold text-gray-800"><?php echo htmlspecialchars($_SESSION['user_id']); ?></p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-gray-600 text-sm mb-1">Username</p>
                            <p class="font-bold text-gray-800"><?php echo htmlspecialchars($_SESSION['username']); ?></p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-gray-600 text-sm mb-1">Email</p>
                            <p class="font-bold text-gray-800"><?php echo htmlspecialchars($_SESSION['email']); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Status Keamanan -->
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">🔐 Status Keamanan</h2>
                    <div class="border-l-4 <?php echo $border_color; ?> bg-gray-50 p-4 rounded-lg">
                        <?php if ($login_type == 'vulnerable'): ?>
                            <h3 class="font-bold text-red-600 text-lg mb-2">Login via Vulnerable Page</h3>
                            <p class="text-gray-700 text-sm mb-3">
                                Anda berhasil login melalui halaman yang rentan terhadap SQL Injection. 
                                Di aplikasi nyata, ini sangat BERBAHAYA!
                            </p>
                            <div class="bg-red-50 p-3 rounded mb-3">
                                <p class="text-red-800 text-sm font-semibold mb-1">⚠️ Risiko:</p>
                                <ul class="text-xs text-red-700 space-y-1 list-disc list-inside">
                                    <li>Attacker bisa bypass authentication</li>
                                    <li>Data bisa dicuri atau dimodifikasi</li>
                                    <li>Database bisa dihapus</li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <h3 class="font-bold text-green-600 text-lg mb-2">Login via Secure Page</h3>
                            <p class="text-gray-700 text-sm mb-3">
                                Anda berhasil login melalui halaman yang aman. Sistem menggunakan 
                                prepared statement untuk melindungi dari SQL Injection.
                            </p>
                            <div class="bg-green-50 p-3 rounded mb-3">
                                <p class="text-green-800 text-sm font-semibold mb-1">✅ Perlindungan:</p>
                                <ul class="text-xs text-green-700 space-y-1 list-disc list-inside">
                                    <li>Query dan data terpisah</li>
                                    <li>Input tidak bisa mengubah struktur SQL</li>
                                    <li>Aman dari SQL Injection</li>
                                </ul>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Users -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">📊 Data Semua User</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Username</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Password</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php
                        $query = "SELECT * FROM users";
                        $result = mysqli_query($conn, $query);
                        
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr class='hover:bg-gray-50'>";
                            echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-900'>" . htmlspecialchars($row['id']) . "</td>";
                            echo "<td class='px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900'>" . htmlspecialchars($row['username']) . "</td>";
                            echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-900'>" . htmlspecialchars($row['email']) . "</td>";
                            echo "<td class='px-6 py-4 whitespace-nowrap text-sm text-gray-500'>" . htmlspecialchars($row['password']) . "</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <p class="text-xs text-gray-500 mt-4">💡 Catatan: Dalam aplikasi nyata, JANGAN tampilkan password dalam bentuk plain text!</p>
        </div>

        <!-- Action Buttons -->
        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                <div class="text-4xl mb-3">🏠</div>
                <h3 class="font-bold text-gray-800 mb-2">Kembali ke Home</h3>
                <p class="text-sm text-gray-600 mb-4">Lihat perbandingan kedua halaman login</p>
                <a href="index.php" class="inline-block bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold transition duration-200">
                    Ke Beranda
                </a>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                <div class="text-4xl mb-3">⚠️</div>
                <h3 class="font-bold text-gray-800 mb-2">Coba Vulnerable</h3>
                <p class="text-sm text-gray-600 mb-4">Test SQL Injection attack</p>
                <a href="logout.php?redirect=vulnerable" class="inline-block bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-lg font-semibold transition duration-200">
                    Login Vulnerable
                </a>
            </div>

            <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                <div class="text-4xl mb-3">✅</div>
                <h3 class="font-bold text-gray-800 mb-2">Coba Secure</h3>
                <p class="text-sm text-gray-600 mb-4">Test dengan prepared statement</p>
                <a href="logout.php?redirect=secure" class="inline-block bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg font-semibold transition duration-200">
                    Login Secure
                </a>
            </div>
        </div>

        <!-- Educational Note -->
        <div class="mt-8 bg-gradient-to-r from-yellow-100 to-orange-100 rounded-lg shadow-lg p-6">
            <h3 class="font-bold text-gray-800 text-xl mb-3">📖 Kesimpulan</h3>
            <div class="grid md:grid-cols-2 gap-4">
                <div class="bg-white rounded-lg p-4">
                    <h4 class="font-bold text-red-600 mb-2">❌ Jangan Gunakan:</h4>
                    <ul class="text-sm text-gray-700 space-y-1">
                        <li>• String concatenation dalam SQL query</li>
                        <li>• Input langsung tanpa validasi</li>
                        <li>• Query dinamis tanpa prepared statement</li>
                    </ul>
                </div>
                <div class="bg-white rounded-lg p-4">
                    <h4 class="font-bold text-green-600 mb-2">✅ Selalu Gunakan:</h4>
                    <ul class="text-sm text-gray-700 space-y-1">
                        <li>• Prepared statements / parameterized queries</li>
                        <li>• Input validation dan sanitization</li>
                        <li>• Principle of least privilege untuk database</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>
</html>