<?php
require_once 'includes/auth.php';
require_once 'includes/config.php';

if (isLoggedIn()) {
    header('Location: ' . (currentRole() === 'admin' ? 'admin_dashboard.php' : 'user_dashboard.php'));
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($fullName === '' || $username === '' || $password === '') {
        $error = 'กรุณากรอกข้อมูลให้ครบทุกช่อง';
    } elseif (strlen($password) < 6) {
        $error = 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร';
    } elseif ($password !== $confirm) {
        $error = 'รหัสผ่านทั้งสองช่องไม่ตรงกัน';
    } else {
        // ตรวจสอบว่ามี username นี้แล้วหรือยัง
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'ชื่อผู้ใช้นี้ถูกใช้งานแล้ว กรุณาเลือกชื่ออื่น';
        } else {
            // ผู้ใช้ที่ลงทะเบียนผ่านหน้านี้จะได้ role เป็น 'user' เสมอ
            // (การสร้างบัญชีแอดมินทำผ่าน setup.php เท่านั้น เพื่อความปลอดภัย)
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (full_name, username, password, role) VALUES (?, ?, ?, ?)');
            $stmt->execute([$fullName, $username, $hash, 'user']);

            $success = 'ลงทะเบียนสำเร็จ! กรุณาเข้าสู่ระบบ';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ลงทะเบียน - ระบบตรวจไซต์งาน</title>
<style>
    body { font-family: 'Sarabun', Arial, sans-serif; background:#f2f4f7; display:flex; align-items:center; justify-content:center; min-height:100vh; margin:0; padding:20px 0; box-sizing:border-box; }
    .card { background:#fff; padding:32px; border-radius:12px; box-shadow:0 4px 16px rgba(0,0,0,0.08); width:100%; max-width:360px; }
    h1 { font-size:20px; margin-bottom:24px; text-align:center; }
    label { display:block; margin-bottom:6px; font-size:14px; color:#333; }
    input { width:100%; padding:10px 12px; margin-bottom:16px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box; font-size:14px; }
    button { width:100%; padding:11px; background:#2563eb; color:#fff; border:none; border-radius:8px; font-size:15px; cursor:pointer; }
    button:hover { background:#1d4ed8; }
    .error { background:#fee2e2; color:#b91c1c; padding:10px; border-radius:8px; font-size:13px; margin-bottom:16px; }
    .success { background:#dcfce7; color:#15803d; padding:10px; border-radius:8px; font-size:13px; margin-bottom:16px; }
    .link { text-align:center; margin-top:16px; font-size:14px; }
    a { color:#2563eb; text-decoration:none; }
</style>
</head>
<body>
    <div class="card">
        <h1>ลงทะเบียนผู้ใช้ใหม่</h1>

        <?php if ($error): ?>
            <div class="error"><?= e($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="success"><?= e($success) ?> <a href="index.php">ไปหน้าเข้าสู่ระบบ</a></div>
        <?php endif; ?>

        <?php if (!$success): ?>
        <form method="post" action="register.php">
            <label for="full_name">ชื่อ-นามสกุล</label>
            <input type="text" id="full_name" name="full_name" required autofocus>

            <label for="username">ชื่อผู้ใช้</label>
            <input type="text" id="username" name="username" required>

            <label for="password">รหัสผ่าน</label>
            <input type="password" id="password" name="password" required>

            <label for="confirm_password">ยืนยันรหัสผ่าน</label>
            <input type="password" id="confirm_password" name="confirm_password" required>

            <button type="submit">ลงทะเบียน</button>
        </form>
        <?php endif; ?>

        <div class="link"><a href="index.php">← กลับไปหน้าเข้าสู่ระบบ</a></div>
    </div>
</body>
</html>
