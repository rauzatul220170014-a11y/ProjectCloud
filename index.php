<?php
session_start();
include "koneksi.php";
include "mail_config.php";

$error_message = ""; // Menampung pesan error
$is_blocked = false; // Status akun diblokir
$remaining_seconds = 0; // Untuk countdown JS

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $ip       = $_SERVER['REMOTE_ADDR'];
    $result = $conn->query("SELECT * FROM users WHERE username='$username'");
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $current_time = new DateTime();
        $blocked_until = isset($user['blocked_until']) && $user['blocked_until'] ? new DateTime($user['blocked_until']) : null;

        // Cek apakah user sedang diblokir
        if ($blocked_until && $current_time < $blocked_until) {
            $remaining = $blocked_until->getTimestamp() - $current_time->getTimestamp();
            $remaining_seconds = $remaining; // untuk JS
            $minutes = floor($remaining / 60);
            $seconds = $remaining % 60;
            $error_message = "⚠️ Akun dibekukan sementara. Coba lagi dalam {$minutes} menit {$seconds} detik.";
            $is_blocked = true;
        } else {
            $conn->query("UPDATE users SET blocked_until = NULL, login_attempts = 0 WHERE username='$username'");

            // Cek password
            if (password_verify($password, $user['password'])) {
                $_SESSION['username'] = $username;
                $conn->query("INSERT INTO login_logs (username, status, ip_address) VALUES ('$username','berhasil','$ip')");
                header("Location: dashboard.php");
                exit;
            } else {
                $conn->query("INSERT INTO login_logs (username, status, ip_address) VALUES ('$username','gagal','$ip')");
                $login_attempts = $user['login_attempts'] + 1;
                $blocked_time = null;

                if ($login_attempts >= 3) {
                    $blocked_time = date('Y-m-d H:i:s', strtotime('+2 minutes'));
                    sendAlertEmail($user['email'], $username, $ip);
                    $error_message = "⚠️ Terjadi 3 kali gagal login. Email peringatan dikirim! Akun dibekukan 2 menit.";
                    $login_attempts = 0; // reset setelah blokir
                    $is_blocked = true;
                    $remaining_seconds = 120; // 2 menit
                } else {
                    $error_message = "Password salah!";
                }
                $conn->query("UPDATE users SET login_attempts = $login_attempts, last_attempt = NOW(), blocked_until = " . ($blocked_time ? "'$blocked_time'" : "NULL") . " WHERE username='$username'");
            }
        }
    } else {
        $conn->query("INSERT INTO login_logs (username, status, ip_address) VALUES ('$username','gagal','$ip')");
        $error_message = "Username tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Aman</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        /* =============== GLOBAL STYLE =============== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #4A90E2, #9013FE);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* =============== CONTAINER STYLE =============== */
        .container {
            width: 370px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 16px;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
            padding: 30px 40px;
            color: #fff;
            text-align: center;
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: scale(0.95);}
            to {opacity: 1; transform: scale(1);}
        }

        h2 {
            margin-bottom: 20px;
            font-weight: 600;
            font-size: 26px;
        }

        /* =============== FORM STYLE =============== */
        form input {
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 15px;
            border: none;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.25);
            color: #fff;
            font-size: 14px;
            outline: none;
            transition: 0.3s ease;
        }

        form input::placeholder {
            color: rgba(255, 255, 255, 0.8);
        }

        form input:focus {
            background: rgba(255, 255, 255, 0.4);
            transform: scale(1.03);
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #4A90E2, #9013FE);
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s ease;
        }

        button:hover {
            background: linear-gradient(135deg, #5AA0F2, #A82DFE);
            transform: translateY(-2px);
        }

        button:disabled {
            background: rgba(255, 255, 255, 0.3);
            cursor: not-allowed;
        }

        .error-message {
            background: rgba(255, 0, 0, 0.15);
            color: #ffdddd;
            border: 1px solid rgba(255, 0, 0, 0.4);
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 15px;
            font-size: 14px;
            text-align: center;
            animation: fadeMessage 0.6s ease;
        }

        @keyframes fadeMessage {
            from {opacity: 0;}
            to {opacity: 1;}
        }

        p {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.8);
            margin-top: 10px;
        }

        a {
            color: #FFD700;
            text-decoration: none;
            font-weight: 500;
        }

        a:hover {
            text-decoration: underline;
        }

        /* =============== DISABLED EFFECT =============== */
        input[disabled], button[disabled] {
            opacity: 0.6;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>🔐 Login Sistem</h2>
    <?php if (!empty($error_message)) : ?>
        <div class="error-message" id="error-message"><?= htmlspecialchars($error_message) ?></div>
    <?php endif; ?>
    <form method="POST" id="login-form">
        <input type="text" name="username" placeholder="Username" required <?= $is_blocked ? "disabled" : "" ?>><br>
        <input type="password" name="password" placeholder="Password" required <?= $is_blocked ? "disabled" : "" ?>><br>
        <button type="submit" name="login" <?= $is_blocked ? "disabled" : "" ?>>Login</button>
        <p>Belum punya akun? <a href="register.php">Daftar</a></p>
    </form>
</div>

<?php if ($is_blocked && $remaining_seconds > 0): ?>
<script>
let remaining = <?= $remaining_seconds ?>;
const form = document.getElementById('login-form');
const errorDiv = document.getElementById('error-message');

const countdown = setInterval(() => {
    if (remaining <= 0) {
        clearInterval(countdown);
        errorDiv.innerText = "✅ Akun sudah bisa login kembali.";
        form.querySelectorAll('input, button').forEach(el => el.disabled = false);
    } else {
        let minutes = Math.floor(remaining / 60);
        let seconds = remaining % 60;
        errorDiv.innerText = `⚠️ Akun dibekukan sementara. Coba lagi dalam ${minutes} menit ${seconds} detik.`;
        remaining--;
    }
}, 1000);
</script>
<?php endif; ?>
</body>
</html>
