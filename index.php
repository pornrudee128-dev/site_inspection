<?php
require_once 'includes/auth.php';
require_once 'includes/config.php';

// ถ้าล็อกอินอยู่แล้ว ให้เด้งไปหน้าที่ตรงกับ role ทันที
if (isLoggedIn()) {
    header('Location: ' . (currentRole() === 'admin' ? 'admin_dashboard.php' : 'user_dashboard.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'กรุณากรอกชื่อผู้ใช้และรหัสผ่านให้ครบ';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role']      = $user['role'];

            header('Location: ' . ($user['role'] === 'admin' ? 'admin_dashboard.php' : 'user_dashboard.php'));
            exit;
        } else {
            $error = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เข้าสู่ระบบ - ระบบตรวจไซต์งาน</title>
<style>
    body { font-family: 'Sarabun', Arial, sans-serif; background:#f2f4f7; display:flex; align-items:center; justify-content:center; height:100vh; margin:0; }
    .card { background:#fff; padding:32px; border-radius:12px; box-shadow:0 4px 16px rgba(0,0,0,0.08); width:100%; max-width:360px; }
    h1 { font-size:20px; margin-bottom:4px; text-align:center; }
    p.sub { text-align:center; color:#666; margin-top:0; margin-bottom:24px; font-size:14px;}
    label { display:block; margin-bottom:6px; font-size:14px; color:#333; }
    input { width:100%; padding:10px 12px; margin-bottom:16px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box; font-size:14px; }
    button { width:100%; padding:11px; background:#2563eb; color:#fff; border:none; border-radius:8px; font-size:15px; cursor:pointer; }
    button:hover { background:#1d4ed8; }
    .error { background:#fee2e2; color:#b91c1c; padding:10px; border-radius:8px; font-size:13px; margin-bottom:16px; }
    .link { text-align:center; margin-top:16px; font-size:14px; }
    a { color:#2563eb; text-decoration:none; }
</style>
</head>
<body>
    <div class="card">
        <h1>ระบบตรวจไซต์งาน</h1>
        <p class="sub">เข้าสู่ระบบเพื่อเช็คชื่อเข้าตรวจงาน</p>

        <?php if ($error): ?>
            <div class="error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="index.php">
            <label for="username">ชื่อผู้ใช้</label>
            <input type="text" id="username" name="username" required autofocus>

            <label for="password">รหัสผ่าน</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">เข้าสู่ระบบ</button>
        </form>

        <div class="link">ยังไม่มีบัญชี? <a href="register.php">ลงทะเบียนที่นี่</a></div>
    </div>
</body>
</html>
