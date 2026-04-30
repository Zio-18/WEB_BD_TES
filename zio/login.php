<?php
session_start();

if (isset($_SESSION['admin_login']) && $_SESSION['admin_login'] === true) {
    header("Location: admin.php");
    exit();
}

include 'koneksi.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = MD5(trim($_POST['password']));

    $sql   = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $hasil = mysqli_query($koneksi, $sql);

    if (mysqli_num_rows($hasil) == 1) {
        $_SESSION['admin_login'] = true;
        $_SESSION['admin_user']  = $username;
        header("Location: admin.php");
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Zio's Galaxy</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;600&display=swap');
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Rajdhani', sans-serif;
            background: radial-gradient(circle at center, #1b2735 0%, #090a0f 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        body::before {
            content: '';
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-image:
                radial-gradient(1px 1px at 10% 20%, rgba(255,255,255,0.6) 0%, transparent 100%),
                radial-gradient(1px 1px at 30% 60%, rgba(255,255,255,0.4) 0%, transparent 100%),
                radial-gradient(1px 1px at 60% 10%, rgba(255,255,255,0.5) 0%, transparent 100%),
                radial-gradient(1px 1px at 80% 80%, rgba(255,255,255,0.6) 0%, transparent 100%),
                radial-gradient(1px 1px at 90% 30%, rgba(100,255,218,0.4) 0%, transparent 100%);
            pointer-events: none;
            z-index: 0;
        }
        .login-box {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(100,255,218,0.3);
            border-radius: 16px;
            padding: 50px 40px;
            width: 380px;
            box-shadow: 0 0 40px rgba(100,255,218,0.1), 0 20px 60px rgba(0,0,0,0.5);
            position: relative;
            z-index: 1;
            animation: fadeIn 0.6s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .login-title {
            font-family: 'Orbitron', sans-serif;
            text-align: center;
            font-size: 1.4rem;
            color: #64ffda;
            letter-spacing: 3px;
            margin-bottom: 8px;
            text-transform: uppercase;
        }
        .login-subtitle {
            text-align: center;
            color: #8892b0;
            font-size: 0.9rem;
            margin-bottom: 35px;
        }
        .form-group { margin-bottom: 20px; }
        label {
            display: block;
            color: #64ffda;
            font-weight: 600;
            font-size: 0.85rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            background: rgba(0,0,0,0.4);
            border: 1px solid rgba(100,255,218,0.2);
            border-radius: 8px;
            color: white;
            font-family: 'Rajdhani', sans-serif;
            font-size: 1rem;
            transition: 0.3s;
        }
        input:focus {
            outline: none;
            border-color: #64ffda;
            box-shadow: 0 0 10px rgba(100,255,218,0.3);
        }
        .btn-login {
            width: 100%;
            padding: 14px;
            background: #64ffda;
            border: none;
            border-radius: 8px;
            color: #090a0f;
            font-family: 'Orbitron', sans-serif;
            font-size: 0.9rem;
            font-weight: 700;
            letter-spacing: 2px;
            cursor: pointer;
            text-transform: uppercase;
            margin-top: 10px;
            transition: 0.3s;
        }
        .btn-login:hover {
            background: white;
            box-shadow: 0 0 20px #64ffda;
            transform: translateY(-2px);
        }
        .error-msg {
            background: rgba(255,80,80,0.1);
            border: 1px solid rgba(255,80,80,0.4);
            color: #ff6b6b;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        .back-link { text-align: center; margin-top: 20px; }
        .back-link a { color: #8892b0; text-decoration: none; font-size: 0.85rem; transition: 0.3s; }
        .back-link a:hover { color: #64ffda; }
        .icon-lock { text-align: center; font-size: 3rem; margin-bottom: 15px; }
    </style>
</head>
<body>
<div class="login-box">
    <div class="icon-lock">🔐</div>
    <h1 class="login-title">Admin Login</h1>
    <p class="login-subtitle">Zio's Galaxy Control Panel</p>

    <?php if ($error): ?>
        <div class="error-msg">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Masukkan username" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password" required>
        </div>
        <button type="submit" class="btn-login">🚀 Masuk</button>
    </form>

    <div class="back-link">
        <a href="index.html">← Kembali ke Portfolio</a>
    </div>
</div>
</body>
</html>
