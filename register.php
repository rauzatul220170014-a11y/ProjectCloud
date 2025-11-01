<?php
include "koneksi.php";

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek = $conn->query("SELECT * FROM users WHERE username='$username'");
    if ($cek->num_rows > 0) {
        echo "<script>alert('Username sudah digunakan!');</script>";
    } else {
        $conn->query("INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')");
        echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Akun</title>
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
            width: 380px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 16px;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
            padding: 35px 40px;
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

        p {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.85);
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
    </style>
</head>
<body>
<div class="container">
    <h2>📝 Daftar Akun Baru</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="register">Daftar</button>
        <p>Sudah punya akun? <a href="index.php">Login</a></p>
    </form>
</div>
</body>
</html>
