<?php
session_start();
require_once 'logger.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $pageName = 'Login Page 2 (Moderate)';
    $pageUrl  = '/login2.php';

    // [TODO คนที่ 2]: เปลี่ยนเงื่อนไขด้านล่างเป็นการ Query เช็ก SHA-256 จาก PostgreSQL หรือ MariaDB
    if ($username === 'user2' && $password === '1234') {
        writeAuthLog($pageUrl, $username, 'SUCCESS', 'Valid credentials');
        $_SESSION['username'] = $username;
        $_SESSION['login_source'] = $pageName;
        header('Location: success.php');
        exit;
    } else {
        writeAuthLog($pageUrl, $username, 'FAILED', 'Invalid username or password');
        $error = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Login Page 2 - Moderate Security</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 100%; max-width: 380px; border-top: 6px solid #fd7e14; }
        .badge { display: inline-block; background: #fff3e6; color: #e8590c; font-size: 12px; font-weight: bold; padding: 4px 10px; border-radius: 20px; margin-bottom: 10px; }
        h2 { margin: 0 0 20px 0; color: #1c1e21; font-size: 22px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; color: #4b4f56; font-size: 14px; }
        input { width: 100%; padding: 10px; margin-bottom: 16px; border: 1px solid #dddfe2; border-radius: 6px; box-sizing: border-box; font-size: 14px; }
        input:focus { outline: none; border-color: #fd7e14; }
        button { width: 100%; padding: 11px; background: #fd7e14; color: #fff; border: none; border-radius: 6px; font-size: 15px; font-weight: bold; cursor: pointer; }
        button:hover { background: #e8590c; }
        .error { background: #ffe5e8; color: #dc3545; padding: 10px; border-radius: 6px; font-size: 13px; margin-bottom: 15px; text-align: center; }
        .nav { margin-top: 20px; text-align: center; font-size: 12px; color: #8d949e; border-top: 1px solid #eee; padding-top: 12px; }
        .nav a { color: #555; text-decoration: none; margin: 0 5px; }
        .nav a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <span class="badge">LEVEL 2 : MODERATE SECURITY</span>
        <h2>เข้าสู่ระบบ (Login Page 2)</h2>
        <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" placeholder="กรอกชื่อผู้ใช้งาน" required>
            <label>Password</label>
            <input type="password" name="password" placeholder="กรอกรหัสผ่าน" required>
            <button type="submit">เข้าสู่ระบบ</button>
        </form>
        <div class="nav">
            สลับหน้าทดสอบ: <a href="login1.php">Page 1</a> | <a href="login2.php"><strong>Page 2</strong></a> | <a href="login3.php">Page 3</a>
        </div>
    </div>
</body>
</html>