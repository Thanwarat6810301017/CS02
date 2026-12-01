<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login1.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Shared Login Success Page</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: #fff; padding: 35px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 100%; max-width: 440px; border-top: 6px solid #0d6efd; text-align: center; }
        .icon { width: 54px; height: 54px; background: #e6f4ea; color: #198754; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 28px; margin: 0 auto 15px auto; font-weight: bold; }
        h2 { margin: 0 0 8px 0; color: #198754; font-size: 22px; }
        .subtitle { font-size: 13px; color: #6c757d; margin-bottom: 22px; }
        .info-box { background: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 16px; text-align: left; margin-bottom: 24px; }
        .info-row { margin-bottom: 10px; font-size: 15px; color: #333; }
        .info-row:last-child { margin-bottom: 0; }
        .label { color: #6c757d; font-size: 13px; display: block; }
        .value { font-weight: bold; color: #0d6efd; font-size: 16px; }
        .btn-group a { display: inline-block; padding: 8px 14px; margin: 4px; background: #e9ecef; color: #333; text-decoration: none; border-radius: 6px; font-size: 13px; font-weight: 600; }
        .btn-group a:hover { background: #dde0e3; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">✓</div>
        <h2>เข้าสู่ระบบสำเร็จ</h2>
        <div class="subtitle">Shared Login Success Page</div>
        <div class="info-box">
            <div class="info-row">
                <span class="label">ชื่อผู้ใช้งาน (Authenticated User):</span>
                <span class="value"><?= htmlspecialchars($_SESSION['username']) ?></span>
            </div>
            <div class="info-row">
                <span class="label">เข้าสู่ระบบมาจากหน้า (Login Source):</span>
                <span class="value"><?= htmlspecialchars($_SESSION['login_source']) ?></span>
            </div>
        </div>
        <div class="btn-group">
            <a href="login1.php">กลับไป Login 1</a>
            <a href="login2.php">กลับไป Login 2</a>
            <a href="login3.php">กลับไป Login 3</a>
        </div>
    </div>
</body>
</html>