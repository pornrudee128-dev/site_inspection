<?php
require_once 'includes/auth.php';
require_once 'includes/config.php';
requireRole('user');

$userId = $_SESSION['user_id'];
$message = '';

// บันทึกการเช็คชื่อเข้าตรวจงานใหม่
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkin'])) {
$siteName = trim($_POST['site_name'] ?? '');

$report_date = $_POST['report_date'] ?? '';
$report_time = $_POST['report_time'] ?? '';

$engineer = $_POST['engineer'] ?? 0;
$contractor = $_POST['contractor'] ?? 0;
$worker = $_POST['worker'] ?? 0;
$other_staff = $_POST['other_staff'] ?? '';

$main_equipment = $_POST['main_equipment'] ?? '';
$equipment_qty = $_POST['equipment_qty'] ?? 0;

$work_detail = $_POST['work_detail'] ?? '';
$problem_detail = $_POST['problem_detail'] ?? '';

$concrete_trip = $_POST['concrete_trip'] ?? 0;
$concrete_volume = $_POST['concrete_volume'] ?? 0;

$produce_time = $_POST['produce_time'] ?? '';
$leave_time = $_POST['leave_time'] ?? '';

$cement_type = $_POST['cement_type'] ?? '';
$cement_weight = $_POST['cement_weight'] ?? 0;
$aggregate_size = $_POST['aggregate_size'] ?? 0;

$concrete_type = $_POST['concrete_type'] ?? '';

$additive = $_POST['additive'] ?? '';
$additive_code = $_POST['additive_code'] ?? '';

$slump = $_POST['slump'] ?? 0;

$concrete_polish = $_POST['concrete_polish'] ?? '';
$concrete_polish_other = $_POST['concrete_polish_other'] ?? '';

$curing_method = $_POST['curing_method'] ?? '';
$curing_other = $_POST['curing_other'] ?? '';

$slump_test = $_POST['slump_test'] ?? '';

$strength_cube = $_POST['strength_cube'] ?? 0;
$cube_no = $_POST['cube_no'] ?? 0;
$curing_day = $_POST['curing_day'] ?? 0;

$weather = $_POST['weather'] ?? '';

$inspector = $_POST['inspector'] ?? '';

$progress_percent = $_POST['progress_percent'] ?? 0;

    if ($siteName === '') {
        $message = 'กรุณากรอกชื่อไซต์งาน';
    } else {
$stmt = $pdo->prepare("
INSERT INTO checkins(
user_id,
site_name,
report_date,
report_time,
engineer,
contractor,
worker,
other_staff,
main_equipment,
equipment_qty,
work_detail,
problem_detail,
concrete_trip,
concrete_volume,
produce_time,
leave_time,
cement_type,
cement_weight,
aggregate_size,
concrete_type,
additive,
additive_code,
slump,
concrete_polish,
concrete_polish_other,
curing_method,
curing_other,
slump_test,
strength_cube,
cube_no,
curing_day,
weather,
inspector,
progress_percent,
status
)
VALUES (
?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,
'pending'
)
");
$stmt->execute([

$userId,
$siteName,

$report_date,
$report_time,

$engineer,
$contractor,
$worker,
$other_staff,

$main_equipment,
$equipment_qty,

$work_detail,
$problem_detail,

$concrete_trip,
$concrete_volume,

$produce_time,
$leave_time,

$cement_type,
$cement_weight,
$aggregate_size,

$concrete_type,

$additive,
$additive_code,

$slump,

$concrete_polish,
$concrete_polish_other,

$curing_method,
$curing_other,

$slump_test,

$strength_cube,
$cube_no,
$curing_day,

$weather,

$inspector,

$progress_percent

]);
        $message = 'เช็คชื่อเข้าตรวจงานสำเร็จ กำลังรอการอนุมัติจากแอดมิน';
    }
}

// ดึงประวัติการเช็คชื่อของผู้ใช้คนนี้
$stmt = $pdo->prepare('SELECT * FROM checkins WHERE user_id = ? ORDER BY checkin_time DESC');
$stmt->execute([$userId]);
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
<title>เช็คชื่อเข้าตรวจงาน</title>
<style>
    body { font-family:'Sarabun', Arial, sans-serif; background:#f2f4f7; margin:0; }
    header { background:#fff; padding:16px 24px; display:flex; justify-content:space-between; align-items:center; box-shadow:0 1px 4px rgba(0,0,0,0.06); }
    header h1 { font-size:18px; margin:0; }
    header a { color:#dc2626; text-decoration:none; font-size:14px; }
    .container { max-width:640px; margin:24px auto; padding:0 16px; }
    .card { background:#fff; padding:24px; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.05); margin-bottom:20px; }
    .card h2 { font-size:16px; margin-top:0; }
    label { display:block; margin-bottom:6px; font-size:14px; color:#333; }
    input, textarea { width:100%; padding:10px 12px; margin-bottom:16px; border:1px solid #ccc; border-radius:8px; box-sizing:border-box; font-size:14px; font-family:inherit; }
    button { padding:10px 20px; background:#2563eb; color:#fff; border:none; border-radius:8px; font-size:14px; cursor:pointer; }
    button:hover { background:#1d4ed8; }
    .message { background:#dbeafe; color:#1e40af; padding:10px; border-radius:8px; font-size:13px; margin-bottom:16px; }
    table { width:100%; border-collapse:collapse; font-size:14px; }
    th, td { text-align:left; padding:10px 8px; border-bottom:1px solid #eee; }
    .badge { padding:3px 10px; border-radius:999px; font-size:12px; font-weight:600; }
</style>
</head>
<body>
<header>
    <h1>สวัสดี, <?= e($_SESSION['full_name']) ?> (ผู้ใช้)</h1>
    <a href="logout.php">ออกจากหระบบ</a>
</header>

<div class="container">
 
        <h2>บันทึกการดำเนินงานประจำวัน</h2>

        <?php if ($message): ?>
            <div class="message"><?= e($message) ?></div>
        <?php endif; ?>

     <form method="post" action="user_dashboard.php" enctype="multipart/form-data">
            <label for="site_name">รายชื่อคนเข้าตรวจงาน</label>
            <input type="text" id="site_name" name="site_name" placeholder="กรุณากรอก ชื่อ - นามสกุล" required>
             <label for="report_date">วันที่</label>
<input type="date" class="form-control" name="report_date" required>

<div class="col-md-6">
 <label for="report_time">เวลา</label>
<input type="time" class="form-control" name="report_time" required>
</div>


<div class="col-md-3"> <label for="engineer">วิศวกร</label><input type="number" name="engineer" class="form-control" value="0"></div>
<div class="col-md-3"> <label for="contractor">ผู้รับเหมา</label><input type="number" name="contractor" class="form-control" value="0"></div>
<div class="col-md-3"> <label for="worker">คนงาน</label><input type="number" name="worker" class="form-control" value="0"></div>
<div class="col-md-3"> <label for="other_staff">อื่นๆ</label><input type="text" name="other_staff" class="form-control"></div>


 <div style="display: flex; gap: 10px;">
    <div>
        <label for="main_equipment">เครื่องมือหลัก</label>
        <input type="text" id="main_equipment" name="main_equipment" placeholder="กรุณากรอกรายละเอียด" required>
    </div>
    <div>
        <label for="equipment_qty">จำนวน</label>
        <input type="number" id="equipment_qty" name="equipment_qty" placeholder="กรุณากรอกจำนวน" min="1" required>
    </div>
</div>


 <label for="work_detail">การดำเนินงาน</label>
<input type="text" id="work_detail" name="work_detail" placeholder="กรุณากรอกรายละเอียด" required>

<label for="problem_detail">ปัญหาที่พบ</label>
<input type="text" id="problem_detail" name="problem_detail" placeholder="กรุณากรอกรายละเอียด" required>
<input type="file" class="form-control" name="ticket[]" multiple>

<div style="display: flex; gap: 10px;">
     <div>
        <label for="concrete_trip">เทคอนกรีต</label>
        <input type="number" id="concrete_trip" name="concrete_trip" placeholder="กี่เที่ยว" min="1" required>
         <input type="number" id="concrete_volume" name="concrete_volume" placeholder="กี่คิว" min="1" required>
    </div>
</div>


    <div>
        <label>ข้อมูลตั๋ว</label>
    </div>
     <div style="display: flex; gap: 10px;">
    <div>
<label for="product_time">เวลาผลิต</label>
<input type="time" class="form-control" name="produce_time" required>
</div>
<div>
<label for="leave_time">เวลาออก</label>
<input type="time" class="form-control" name="leave_time" required>
</div>
<div>
    <label for="cement_type">ชนิดของซีเมนต์</label>
    <input type="text" id="cement_type" name="cement_type" placeholder="กรุณาระบุต์" required>
 </div>
 
    <div>
        <label for="cement_weight">น้ำหนักซีเมนต์ (กก./ม)</label>
        <input type="number" id="cement_weight" name="cement_weight" placeholder="กรุณาระบุ" step="0.01" min="0" required>
    </div>
    <div>
        <label for="aggregate_size">ขนาดหินโตสุด (มม.)</label>
        <input type="number" id="aggregate_size" name="aggregate_size" placeholder="กรุณาระบุ" step="0.1" min="0" required>
    </div>
</div>
  <div style="display: flex; gap: 10px;">
 <div>
    <label for="concrete_type">ชนิดของคอนกรีต</label>
    <input type="text" id="concrete_type" name="concrete_type" placeholder="กรุณาระบุ" required>
 </div>
 <div>
    <label for="additive">น้ำยาผสมคอนกรีต</label>
    <input type="text" id="additive" name="additive" placeholder="กรุณาระบุ" required>
 </div>
  <div>
    <label for="additive_code">รหัสน้ำยา</label>
    <input type="text" id="additive_code" name="additive_code" placeholder="กรุณาระบุ" required>
 </div>
 <div>
        <label for="slump">การทรุดตัว (ซม.)</label>
        <input type="number" id="slump" name="slump" placeholder="กรุณาระบุ" step="0.01" min="0" required>
    </div>

</div>

<input type="file" class="form-control" name="ticket[]" multiple>
<div>
   <label for="concrete_polish">จี้คอนกรีต / ขัดผิวคอนกรีต</label>
<div style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap; margin-top: 5px;">
    <label style="font-weight: normal; display: flex; align-items: center; gap: 5px;">
        <input type="radio" name="concrete_polish" value="ทำ" required
               onclick="document.getElementById('concrete_polish_other').style.display='none';
                        document.getElementById('concrete_polish_other').required=false;">
        ทำ
    </label>
    <label style="font-weight: normal; display: flex; align-items: center; gap: 5px;">
        <input type="radio" name="concrete_polish" value="ไม่ทำ" required
               onclick="document.getElementById('concrete_polish_other').style.display='none';
                        document.getElementById('concrete_polish_other').required=false;">
        ไม่ทำ
    </label>
    <label style="font-weight: normal; display: flex; align-items: center; gap: 5px;">
        <input type="radio" name="concrete_polish" value="อื่นๆ" required
               onclick="document.getElementById('concrete_polish_other').style.display='inline-block';
                        document.getElementById('concrete_polish_other').required=true;">
        อื่นๆ
    </label>
    <input type="text" id="concrete_polish_other" name="concrete_polish_other"
           placeholder="กรุณาระบุ" style="display:none;">
</div>
</div>






<div>
   <label>เช็คคอนกรีต</label>
<div style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap; margin-top: 5px;">
    <label style="font-weight: normal; display: flex; align-items: center; gap: 5px;">
        <input type="radio" name="curing_method" value="ขัดผิว" required
               onclick="document.getElementById('curing_method_other').style.display='none';
                        document.getElementById('curing_method_other').required=false;">
        ขัดผิว
    </label>
    <label style="font-weight: normal; display: flex; align-items: center; gap: 5px;">
        <input type="radio" name="curing_method" value="ปูผ้าใบ" required
               onclick="document.getElementById('curing_method_other').style.display='none';
                        document.getElementById('curing_method_other').required=false;">
        ปูผ้าใบ
    </label>
    <label style="font-weight: normal; display: flex; align-items: center; gap: 5px;">
        <input type="radio" name="curing_method" value="อื่นๆ" required
               onclick="document.getElementById('curing_method_other').style.display='inline-block';
                        document.getElementById('curing_method_other').required=true;">
        อื่นๆ
    </label>
    <input type="text" id="curing_other" name="curing_other"
           placeholder="กรุณาระบุ" style="display:none;">
</div>
</div>
<div>
        <label for="slump_test"> มีการ Slump Test/Strength</label>
            <input type="text" id="slump_test" name="slump_test" placeholder="กรุณาระบุ" required>
    </div>

<div>
        <label for="strength_cube">Strength ลูกปูนกี่ลูก</label>
                <input type="number" id="strength_cube" name="strength_cube" placeholder="กี่ลูก" min="1" required>
    </div>
<div style="display: flex; gap: 10px;">
 <div>
    <label for="cube_no">ลูกที่</label>
    <input type="number" id="cube_no" name="cube_no" placeholder="กรุณาระบุ" required>
 </div>
<div>
    <label for="curing_day">แช่น้ำกี่วัน</label>
    <input type="number" id="curing_day" name="curing_day" placeholder="กรุณาระบุ" required>
 </div>
 </div>
  <div>

 <input type="file" class="form-control" name="ticket[]" multiple>
 </div>
 <label for="weather">สภาพอากาศ</label>
<div style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap; margin-top: 5px;">
    <label style="font-weight: normal; display: flex; align-items: center; gap: 5px;">
        <input type="radio" name="weather" value="แจ่มใส" required
               onclick="document.getElementById('weather_other').style.display='none';
                        document.getElementById('weather_other').required=false;">
        แจ่มใส
    </label>
    <label style="font-weight: normal; display: flex; align-items: center; gap: 5px;">
        <input type="radio" name="weather" value="ฝนตกเบา" required
               onclick="document.getElementById('weather_other').style.display='none';
                        document.getElementById('weather_other').required=false;">
        ฝนตกเบา
    </label>
    <label style="font-weight: normal; display: flex; align-items: center; gap: 5px;">
        <input type="radio" name="weather" value="ฝนตกหนัก" required
               onclick="document.getElementById('weather_other').style.display='none';
                        document.getElementById('weather_other').required=false;">
        ฝนตกหนัก
    </label>
    <label style="font-weight: normal; display: flex; align-items: center; gap: 5px;">
        <input type="radio" name="weather" value="อื่นๆ" required
               onclick="document.getElementById('weather_other').style.display='inline-block';
                        document.getElementById('weather_other').required=true;">
        อื่นๆ
    </label>
    <input type="text" id="weather_other" name="weather_other"
           placeholder="กรุณาระบุ" style="display:none;">
</div>





            <div>
        <label for="inspector">รายชื่อผู้ตรวจ</label>
        <input type="text" id="inspector" name="inspector" placeholder="กรุณากรอกชื่อ - นามสกุล" required>
    </div>
<div>
    <label for="progress_percent">% ความคืบหน้า (สรุปผลการดำเนินงานรายวัน)</label>
    <input type="number" id="progress_percent" name="progress_percent" 
           placeholder="กรุณากรอก % ความคืบหน้า" 
           min="0" max="100" step="0.01" required>
</div>








    </div>
<div style="text-align: center;">
    <button type="submit" name="checkin" value="1">เช็คชื่อเข้าตรวจงาน</button>
</div>
</div>
    

 
</div>

</div>
</div>

    </div>
</div>



</div>
</div>
</div>
</div>
         
    </div>

    <div class="card">
    <h2>ประวัติการเช็คชื่อของฉัน</h2>
    <?php if (empty($checkins)): ?>
        <p style="color:#888; font-size:14px;">ยังไม่มีประวัติการเช็คชื่อ</p>
    <?php else: ?>
    <table>
        <thead>
            <tr><th>รายชื่อคนเข้าตรวจงาน</th><th>วันที่</th><th>% ความคืบหน้า</th><th>สถานะ</th><th></th></tr>
        </thead>
        <tbody>
            <?php foreach ($checkins as $c): $s = $statusLabel[$c['status']]; ?>
            <tr>
                <td><?= e($c['site_name']) ?></td>
                <td><?= e($c['report_date']) ?></td>
                <td><?= $c['progress_percent'] !== null ? e($c['progress_percent']) . '%' : '-' ?></td>
                <td><span class="badge" style="color:<?= $s[1] ?>; background:<?= $s[2] ?>;"><?= $s[0] ?></span></td>
                <td>
                    <button class="btn btn-detail" type="button" onclick="toggleDetail(<?= (int)$c['id'] ?>)">ดูรายละเอียด</button>
                </td>
            </tr>
            <tr class="detail-row">
                <td colspan="5">
                    <div class="detail-panel" id="detail-<?= (int)$c['id'] ?>">

                        <div class="section-title">ข้อมูลทั่วไป</div>
                        <div class="detail-grid">
                            <div><strong>รายชื่อคนเข้าตรวจงาน</strong><?= val($c['site_name']) ?></div>
                            <div><strong>วันที่</strong><?= val($c['report_date']) ?></div>
                            <div><strong>เวลา</strong><?= val($c['report_time']) ?></div>
                            <div><strong>วิศวกร</strong><?= val($c['engineer']) ?></div>
                            <div><strong>ผู้รับเหมา</strong><?= val($c['contractor']) ?></div>
                            <div><strong>คนงาน</strong><?= val($c['worker']) ?></div>
                            <div><strong>อื่นๆ (บุคลากร)</strong><?= val($c['other_staff']) ?></div>
                        </div>

                        <div class="section-title">เครื่องมือ / การดำเนินงาน</div>
                        <div class="detail-grid">
                            <div><strong>เครื่องมือหลัก</strong><?= val($c['main_equipment']) ?></div>
                            <div><strong>จำนวน</strong><?= val($c['equipment_qty']) ?></div>
                            <div><strong>การดำเนินงาน</strong><?= val($c['work_detail']) ?></div>
                            <div><strong>ปัญหาที่พบ</strong><?= val($c['problem_detail']) ?></div>
                        </div>

                        <div class="section-title">คอนกรีต / ตั๋ว</div>
                        <div class="detail-grid">
                            <div><strong>เทคอนกรีต (เที่ยว)</strong><?= val($c['concrete_trip']) ?></div>
                            <div><strong>เทคอนกรีต (คิว)</strong><?= val($c['concrete_volume']) ?></div>
                            <div><strong>เวลาผลิต</strong><?= val($c['produce_time']) ?></div>
                            <div><strong>เวลาออก</strong><?= val($c['leave_time']) ?></div>
                            <div><strong>ชนิดของซีเมนต์</strong><?= val($c['cement_type']) ?></div>
                            <div><strong>น้ำหนักซีเมนต์ (กก./ม³)</strong><?= val($c['cement_weight']) ?></div>
                            <div><strong>ขนาดหินโตสุด (มม.)</strong><?= val($c['aggregate_size']) ?></div>
                            <div><strong>ชนิดของคอนกรีต</strong><?= val($c['concrete_type']) ?></div>
                            <div><strong>น้ำยาผสมคอนกรีต</strong><?= val($c['additive']) ?></div>
                            <div><strong>รหัสน้ำยา</strong><?= val($c['additive_code']) ?></div>
                            <div><strong>การทรุดตัว (ซม.)</strong><?= val($c['slump']) ?></div>
                        </div>

                        <div class="section-title">ขัดผิว / บ่ม</div>
                        <div class="detail-grid">
                            <div><strong>จี้คอนกรีต/ขัดผิว</strong><?= val($c['concrete_polish']) ?><?= $c['concrete_polish_other'] ? ' (' . e($c['concrete_polish_other']) . ')' : '' ?></div>
                            <div><strong>เช็คคอนกรีต / วิธีบ่ม</strong><?= val($c['curing_method']) ?><?= $c['curing_other'] ? ' (' . e($c['curing_other']) . ')' : '' ?></div>
                        </div>

                        <div class="section-title">Slump Test / Strength</div>
                        <div class="detail-grid">
                            <div><strong>มีการ Slump Test/Strength</strong><?= val($c['slump_test']) ?></div>
                            <div><strong>ลูกปูนกี่ลูก</strong><?= val($c['strength_cube']) ?></div>
                            <div><strong>ลูกที่</strong><?= val($c['cube_no']) ?></div>
                            <div><strong>แช่น้ำกี่วัน</strong><?= val($c['curing_day']) ?></div>
                        </div>

                        <div class="section-title">สภาพอากาศ / ผู้ตรวจ</div>
                        <div class="detail-grid">
                            <div><strong>สภาพอากาศ</strong><?= val($c['weather']) ?></div>
                            <div><strong>รายชื่อผู้ตรวจ</strong><?= val($c['inspector']) ?></div>
                        </div>

                    </div>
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
