<?php
require_once 'includes/auth.php';
require_once 'includes/config.php';
requireRole('admin');

$adminId = $_SESSION['user_id'];
$message = '';

// อนุมัติ / ปฏิเสธ การเช็คชื่อ
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['checkin_id'])) {
    $checkinId = (int) $_POST['checkin_id'];
    $action = $_POST['action'] === 'approve' ? 'approved' : 'rejected';

   $stmt = $pdo->prepare("
UPDATE checkins
SET status = ?, approved_by = ?
WHERE id = ?
");

$stmt->execute([
    $action,
    $adminId,
    $checkinId
]);
    $stmt->execute([$action, $adminId, $checkinId]);

    $message = $action === 'approved' ? 'อนุมัติการเข้าตรวจงานเรียบร้อยแล้ว' : 'ปฏิเสธการเข้าตรวจงานเรียบร้อยแล้ว';
}

// ดึงรายการทั้งหมด พร้อมชื่อผู้ใช้
$stmt = $pdo->query('
    SELECT c.*, u.full_name, u.username
    FROM checkins c
    JOIN users u ON u.id = c.user_id
    ORDER BY FIELD(c.status, "pending", "approved", "rejected"), c.checkin_time DESC
');
$checkins = $stmt->fetchAll();

$statusLabel = [
    'pending'  => ['รอการอนุมัติ', '#f59e0b', '#fffbeb'],
    'approved' => ['อนุมัติแล้ว', '#16a34a', '#f0fdf4'],
    'rejected' => ['ถูกปฏิเสธ', '#dc2626', '#fef2f2'],
    ];
    function val($value)
{
    return e($value ?? '-');
}

?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>อนุมัติการเข้าตรวจงาน - แอดมิน</title>
<style>
    body { font-family:'Sarabun', Arial, sans-serif; background:#f2f4f7; margin:0; }
    header { background:#fff; padding:16px 24px; display:flex; justify-content:space-between; align-items:center; box-shadow:0 1px 4px rgba(0,0,0,0.06); }
    header h1 { font-size:18px; margin:0; }
    header a { color:#dc2626; text-decoration:none; font-size:14px; }
    .container { max-width:900px; margin:24px auto; padding:0 16px; }
    .card { background:#fff; padding:24px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.05); }
    .message { background:#dbeafe; color:#1e40af; padding:10px; border-radius:8px; font-size:13px; margin-bottom:16px; }
    table { width:100%; border-collapse:collapse; font-size:14px; }
    th, td { text-align:left; padding:10px 8px; border-bottom:1px solid #eee; vertical-align:top; }
    .badge { padding:3px 10px; border-radius:999px; font-size:12px; font-weight:600; white-space:nowrap; }
    .btn { padding:7px 14px; border:none; border-radius:6px; font-size:13px; cursor:pointer; margin-right:6px; }
    .btn-approve { background:#16a34a; color:#fff; }
    .btn-reject { background:#dc2626; color:#fff; }
    .note { color:#888; font-size:12px; }
</style>
</head>
<body>
    <script>
function toggleDetail(id){
    var row = document.getElementById("detail-"+id);

    if(row.style.display=="none" || row.style.display==""){
        row.style.display="table-row";
    }else{
        row.style.display="none";
    }
}
</script>
<header>
    <h1>แผงควบคุมแอดมิน - อนุมัติการเข้าตรวจงาน</h1>
    <a href="logout.php">ออกจากระบบ</a>
</header>

<div class="container">
    <div class="card">
        <?php if ($message): ?>
            <div class="message"><?= e($message) ?></div>
        <?php endif; ?>

        <?php if (empty($checkins)): ?>
            <p style="color:#888;">ยังไม่มีรายการเช็คชื่อเข้าตรวจงาน</p>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ผู้ใช้</th><th>ไซต์งาน</th><th>เวลาเช็คชื่อ</th><th>สถานะ</th><th>การจัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($checkins as $c): $s = $statusLabel[$c['status']]; ?>
                <tr>
                    <td>
                        <?= e($c['full_name']) ?><br>
                        <span class="note">@<?= e($c['username']) ?></span>
                    </td>
                    <td>
                        <?= e($c['site_name']) ?>
                        <?php if (!empty($c['note'])): ?><br><span class="note"><?= e($c['note']) ?></span><?php endif; ?>
                    </td>
                    <td><?= e($c['checkin_time']) ?></td>
                    <td><span class="badge" style="color:<?= $s[1] ?>; background:<?= $s[2] ?>;"><?= $s[0] ?></span></td>
                    <td>

<button type="button"
        onclick="toggleDetail(<?= (int)$c['id'] ?>)">
ดูรายละเอียด
</button>

<br><br>

<?php if ($c['status'] === 'pending'): ?>
                        <form method="post" action="admin_dashboard.php" style="display:inline;">
                            <input type="hidden" name="checkin_id" value="<?= (int)$c['id'] ?>">
                            <button class="btn btn-approve" type="submit" name="action" value="approve">อนุมัติ</button>
                            <button class="btn btn-reject" type="submit" name="action" value="reject">ปฏิเสธ</button>
                        </form>
                        <?php else: ?>
                            <span class="note">ดำเนินการแล้ว</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr id="detail-<?= (int)$c['id'] ?>" style="display:none;">
<td colspan="5">

<h3>ข้อมูลทั่วไป</h3>

<p><b>รายชื่อคนเข้าตรวจงาน</b>
<?= val($c['site_name']) ?></p>

<p><b>วันที่</b>
<?= val($c['report_date']) ?></p>

<p><b>เวลา</b>
<?= val($c['report_time']) ?></p>

<p><b>วิศวกร</b>
<?= val($c['engineer']) ?></p>

<p><b>ผู้รับเหมา</b>
<?= val($c['contractor']) ?></p>

<p><b>คนงาน</b>
<?= val($c['worker']) ?></p>

<p><b>อื่นๆ</b>
<?= val($c['other_staff']) ?></p>

<hr>

<h3>เครื่องมือ / การดำเนินงาน</h3>

<p><b>เครื่องมือหลัก</b>
<?= val($c['main_equipment']) ?></p>

<p><b>จำนวน</b>
<?= val($c['equipment_qty']) ?></p>

<p><b>การดำเนินงาน</b>
<?= val($c['work_detail']) ?></p>

<p><b>ปัญหาที่พบ</b>
<?= val($c['problem_detail']) ?></p>

<hr>

<h3>คอนกรีต / ตั๋ว</h3>

<p><b>เทคอนกรีต (เที่ยว)</b>
<?= val($c['concrete_trip']) ?></p>

<p><b>เทคอนกรีต (คิว)</b>
<?= val($c['concrete_volume']) ?></p>

<p><b>เวลาผลิต</b>
<?= val($c['produce_time']) ?></p>

<p><b>เวลาออก</b>
<?= val($c['leave_time']) ?></p>

<p><b>ชนิดของซีเมนต์</b>
<?= val($c['cement_type']) ?></p>

<p><b>น้ำหนักซีเมนต์</b>
<?= val($c['cement_weight']) ?></p>

<p><b>ขนาดหินโตสุด</b>
<?= val($c['aggregate_size']) ?></p>

<p><b>ชนิดของคอนกรีต</b>
<?= val($c['concrete_type']) ?></p>

<p><b>น้ำยาผสมคอนกรีต</b>
<?= val($c['additive']) ?></p>

<p><b>รหัสน้ำยา</b>
<?= val($c['additive_code']) ?></p>

<p><b>การทรุดตัว</b>
<?= val($c['slump']) ?></p>

<hr>

<h3>ขัดผิว / บ่ม</h3>

<p><b>จี้คอนกรีต / ขัดผิว</b>

<?= val($c['concrete_polish']) ?>

<?php
if(!empty($c['concrete_polish_other'])){
    echo " (".e($c['concrete_polish_other']).")";
}
?>

</p>

<p><b>เช็คคอนกรีต / วิธีบ่ม</b>

<?= val($c['curing_method']) ?>

<?php
if(!empty($c['curing_other'])){
    echo " (".e($c['curing_other']).")";
}
?>

</p>

<hr>

<h3>Slump Test / Strength</h3>

<p><b>Slump Test</b>

<?= val($c['slump_test']) ?>

</p>

<p><b>Strength ลูกปูน</b>

<?= val($c['strength_cube']) ?>

</p>

<p><b>ลูกที่</b>

<?= val($c['cube_no']) ?>

</p>

<p><b>แช่น้ำ</b>

<?= val($c['curing_day']) ?>

วัน</p>

<hr>

<h3>สภาพอากาศ / ผู้ตรวจ</h3>

<p><b>สภาพอากาศ</b>

<?= val($c['weather']) ?>

</p>

<p><b>รายชื่อผู้ตรวจ</b>

<?= val($c['inspector']) ?>

</p>

</td>
</tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
