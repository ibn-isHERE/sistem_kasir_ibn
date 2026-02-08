<?php
require_once 'init.php';

if (isLoggedIn()) {
    redirect('pages/shared/dashboard.php');
}

$error = '';
if (isset($_POST['login'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (login($username, $password)) {
        redirect('pages/shared/dashboard.php');
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Kasir</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f5f5f5;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .box {
            background: #fff;
            padding: 40px;
            border-radius: 4px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            width: 100%;
            max-width: 380px;
        }
        h1 { font-size: 22px; font-weight: 600; color: #333; margin-bottom: 25px; text-align: center; }
        .form-group { margin-bottom: 18px; }
        label { display: block; margin-bottom: 5px; font-size: 13px; font-weight: 500; color: #555; }
        input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 3px;
            font-size: 14px;
        }
        input:focus { outline: none; border-color: #0066cc; }
        .btn {
            width: 100%;
            padding: 11px;
            background: #0066cc;
            color: #fff;
            border: none;
            border-radius: 3px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn:hover { background: #0052a3; }
        .alert {
            padding: 10px 12px;
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ef9a9a;
            border-radius: 3px;
            margin-bottom: 18px;
            font-size: 13px;
        }
        .info {
            margin-top: 20px;
            padding: 12px;
            background: #fafafa;
            border-radius: 3px;
            font-size: 12px;
            color: #666;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="box">
        <h1>Sistem Kasir</h1>
        <?php if ($error): ?>
            <div class="alert"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" name="login" class="btn">Login</button>
        </form>
        <div class="info">Default: admin / admin123</div>
    </div>
</body>
</html>
