<?php
// ==========================================
// สคริปต์นี้ใช้สร้างบัญชี "แอดมิน" คนแรกเท่านั้น
// วิธีใช้: เปิดไฟล์นี้ผ่านเบราว์เซอร์ 1 ครั้ง กรอกฟอร์ม
// จากนั้น "ลบไฟล์นี้ทิ้งทันที" เพื่อความปลอดภัย
// ==========================================
require_once 'includes/config.php';

$message = '';
$success = false;

// ถ้ามีแอดมินอยู่แล้วในระบบ ให้ปิดการใช้งานสคริปต์นี้
$adminCount = $pdo->query("SELECT COUNT(*) AS c FROM users WHERE role = 'admin'")->fetch()['c'];

if ($adminCount > 0) {
    $message = 'มีบัญชีแอดมินอยู่แล้วในระบบ กรุณาลบไฟล์ setup.php นี้ทิ้งเพื่อความปลอดภัย';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($fullName === '' || $username === '' || strlen($password) < 6) {
        $message = 'กรุณากรอกข้อมูลให้ครบ และรหัสผ่านอย่างน้อย 6 ตัวอักษร';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (full_name, username, password, role) VALUES (?, ?, ?, "admin")');
        $stmt->execute([$fullName, $username, $hash]);
        $success = true;
        $message = 'สร้างบัญชีแอดมินสำเร็จ! กรุณาลบไฟล์ setup.php ทิ้งทันที แล้วไปเข้าสู่ระบบ';
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ตั้งค่าบัญชีแอดมินเริ่มต้น</title>
<style>
    body { font-family:'Sarabun', Arial, sans-serif; background:#f2f4f7; display:flex; align-items:center; justify-content:center; height:100vh; margin:0; }
    .card { background:#fff; padding:32px; border-radius:12px; box-shadow:0 4px 16px rgba(0,0,0,0.08); width:100%; max-width:360px; }
    h1 { font-size:18px; text-align:center; }
    label { display:block; margin-bottom:6px; font-size:14px; }
    input { width:100%; padding:10px; margin-bottom:16px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box; }
    button { width:100%; padding:11px; background:#2563eb; color:#fff; border:none; border-radius:8px; cursor:pointer; }
    .message { background:#fef3c7; color:#92400e; padding:10px; border-radius:8px; font-size:13px; margin-bottom:16px; }
    .success { background:#dcfce7; color:#15803d; }
</style>
</head>
<body>
<div class="card">
    <h1>ตั้งค่าบัญชีแอดมินเริ่มต้น</h1>
    <?php if ($message): ?>
        <div class="message <?= $success ? 'success' : '' ?>"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if ($adminCount == 0 && !$success): ?>
    <form method="post" action="setup.php">
        <label>ชื่อ-นามสกุลแอดมิน</label>
        <input type="text" name="full_name" required>
        <label>ชื่อผู้ใช้แอดมิน</label>
        <input type="text" name="username" required>
        <label>รหัสผ่าน</label>
        <input type="password" name="password" required>
        <button type="submit">สร้างบัญชีแอดมิน</button>
    </form>
    <?php else: ?>
        <p style="text-align:center;"><a href="index.php">ไปหน้าเข้าสู่ระบบ</a></p>
    <?php endif; ?>
</div>
</body>
</html>
