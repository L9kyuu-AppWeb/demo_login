<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Secure - Gunakan Ini!</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-green-500 to-green-600 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-2xl p-8 w-full max-w-md">
        <div class="mb-4">
            <a href="index.php" class="text-green-600 hover:text-green-800 font-semibold text-sm">← Kembali ke Beranda</a>
        </div>

        <div class="bg-green-500 text-white px-4 py-3 rounded-lg mb-6 text-center font-bold">
            ✅ SECURE - Aman Digunakan!
        </div>

        <h2 class="text-3xl font-bold text-gray-800 text-center mb-2">Login Aman</h2>
        <p class="text-gray-600 text-center mb-6 text-sm">Halaman ini AMAN dari SQL Injection</p>

        <?php
        include_once 'config.php';
        session_start();
        $message = '';
        $message_type = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            // KODE AMAN - Menggunakan Prepared Statement
            $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ? AND password = ?");
            mysqli_stmt_bind_param($stmt, "ss", $username, $password);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            echo "<div class='bg-blue-100 border border-blue-400 text-blue-800 px-4 py-3 rounded-lg mb-4'>";
            echo "<strong class='font-bold'>Metode yang digunakan:</strong><br>";
            echo "<code class='text-xs bg-white px-2 py-1 rounded mt-2 inline-block'>Prepared Statement (mysqli_prepare)</code>";
            echo "<p class='text-xs mt-2'>Parameter dipisahkan dari query, sehingga input tidak bisa mengubah struktur SQL</p>";
            echo "</div>";

            if (mysqli_num_rows($result) > 0) {
                $user = mysqli_fetch_assoc($result);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['login_type'] = 'secure';
                
                mysqli_stmt_close($stmt);
                header("Location: dashboard.php");
                exit();
            } else {
                $message = "❌ Login gagal! Username atau password salah.";
                $message_type = 'error';
            }

            mysqli_stmt_close($stmt);
        }
        ?>

        <form method="POST" action="" class="space-y-4">
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Username</label>
                <input type="text" name="username" required 
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-green-500 transition">
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Password</label>
                <input type="password" name="password" required 
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-green-500 transition">
            </div>

            <button type="submit" 
                    class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-4 rounded-lg transition duration-200">
                Login
            </button>
        </form>

        <?php if ($message): ?>
            <div class="mt-4 px-4 py-3 rounded-lg text-center <?php echo $message_type == 'success' ? 'bg-green-100 text-green-800 border border-green-400' : 'bg-red-100 text-red-800 border border-red-400'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="mt-6 bg-green-50 border border-green-300 rounded-lg p-4">
            <h4 class="font-bold text-green-800 mb-2">🛡️ Mengapa Aman?</h4>
            <ul class="text-sm text-green-800 space-y-1 list-disc list-inside">
                <li>Menggunakan <strong>Prepared Statement</strong></li>
                <li>Parameter dipisahkan dari query SQL</li>
                <li>Input user tidak bisa mengubah struktur query</li>
                <li>Payload injection akan dianggap sebagai string biasa</li>
            </ul>
        </div>

        <div class="mt-4 bg-gray-100 border border-gray-300 rounded-lg p-4">
            <h4 class="font-bold text-gray-800 mb-2">👤 Kredensial Valid untuk Testing:</h4>
            <div class="text-sm text-gray-700 space-y-1">
                <p><strong>Username:</strong> admin | <strong>Password:</strong> admin123</p>
                <p><strong>Username:</strong> user1 | <strong>Password:</strong> password1</p>
            </div>
        </div>

        <div class="text-center mt-6">
            <a href="login_vulnerable.php" class="text-green-600 hover:text-green-800 font-bold hover:underline">
                ← Kembali ke Versi Vulnerable
            </a>
        </div>
    </div>
</body>
</html>