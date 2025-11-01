<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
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
            color: #fff;
        }

        /* =============== CONTAINER STYLE =============== */
        .container {
            width: 420px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 16px;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
            padding: 40px 45px;
            text-align: center;
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }

        h2 {
            font-size: 26px;
            margin-bottom: 10px;
            font-weight: 600;
        }

        p {
            font-size: 15px;
            color: rgba(255, 255, 255, 0.85);
            margin-bottom: 25px;
        }

        .username {
            font-weight: 600;
            color: #FFD700;
        }

        a {
            display: inline-block;
            text-decoration: none;
            color: white;
            background: linear-gradient(135deg, #4A90E2, #9013FE);
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            transition: 0.3s ease;
        }

        a:hover {
            background: linear-gradient(135deg, #5AA0F2, #A82DFE);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
<div class="container">
    <h2>🎉 Selamat Datang</h2>
    <p>Halo, <span class="username"><?php echo htmlspecialchars($_SESSION['username']); ?></span>!<br>
    Anda berhasil login ke sistem yang aman.</p>
    <a href="logout.php">Logout</a>
</div>
</body>
</html>
