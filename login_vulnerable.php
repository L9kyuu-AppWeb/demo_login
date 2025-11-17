<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Vulnerable - JANGAN GUNAKAN!</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-red-500 to-red-600 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-2xl p-8 w-full max-w-md">
        <div class="mb-4">
            <a href="index.php" class="text-red-500 hover:text-red-700 font-semibold text-sm">← Kembali ke Beranda</a>
        </div>

        <div class="bg-red-500 text-white px-4 py-3 rounded-lg mb-6 text-center font-bold">
            ⚠️ VULNERABLE - UNTUK DEMO SAJA!
        </div>

        <h2 class="text-3xl font-bold text-gray-800 text-center mb-2">Login Rentan</h2>
        <p class="text-gray-600 text-center mb-6 text-sm">Halaman ini RENTAN terhadap SQL Injection</p>

        <?php
        include_once 'config.php';
        session_start();
        $message = '';
        $message_type = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            // KODE VULNERABLE - Query langsung tanpa prepared statement
            $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
            
            echo "<div class='bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-3 rounded-lg mb-4'>";
            echo "<strong class='font-bold'>Query yang dijalankan:</strong><br>";
            echo "<code class='text-xs bg-white px-2 py-1 rounded mt-2 inline-block break-all'>$query</code>";
            echo "</div>";

            $result = mysqli_query($conn, $query);

            if ($result && mysqli_num_rows($result) > 0) {
                $user = mysqli_fetch_assoc($result);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['login_type'] = 'vulnerable';
                
                header("Location: dashboard.php");
                exit();
            } else {
                $message = "❌ Login gagal! Username atau password salah.";
                $message_type = 'error';
            }
        }
        ?>

        <form method="POST" action="" class="space-y-4">
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Username</label>
                <input type="text" name="username" required 
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-red-500 transition">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Password</label>
                <input type="password" name="password" required 
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-red-500 transition">
            </div>

            <button type="submit" 
                    class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 px-4 rounded-lg transition duration-200">
                Login
            </button>
        </form>

        <?php if ($message): ?>
            <div class="mt-4 px-4 py-3 rounded-lg text-center <?php echo $message_type == 'success' ? 'bg-green-100 text-green-800 border border-green-400' : 'bg-red-100 text-red-800 border border-red-400'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="mt-6 bg-yellow-50 border border-yellow-300 rounded-lg p-4">
            <h4 class="font-bold text-yellow-800 mb-2">💡 Cara Melakukan SQL Injection:</h4>
            <p class="text-sm text-yellow-800 mb-2">Coba masukkan payload ini di username:</p>
            <code class="block bg-white px-3 py-2 rounded text-xs text-red-600 mb-2">admin' OR '1'='1</code>
            <code class="block bg-white px-3 py-2 rounded text-xs text-red-600 mb-2">admin'--</code>
            <code class="block bg-white px-3 py-2 rounded text-xs text-red-600">' OR '1'='1' --</code>
            <p class="text-xs text-yellow-700 mt-2">Password bisa diisi apa saja</p>
        </div>

        <div class="text-center mt-6">
            <a href="login_secure.php" class="text-red-500 hover:text-red-700 font-bold hover:underline">
                🔒 Lihat Versi Aman (Secure) →
            </a>
        </div>
    </div>
</body>
</html>