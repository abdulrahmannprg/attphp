<?php
session_start();

// التأكد من أن المستخدم مسجل دخول وآدمن
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../class/Student.php";  // تضمين كلاس Student
require_once __DIR__ . "/../class/Attendance.php";  // تضمين كلاس Attendance

$student = new Student();
$attendance = new Attendance();

$date = $_GET['date'] ?? date('Y-m-d');  // إذا لم يتم تحديد تاريخ في الرابط، يتم استخدام التاريخ الحالي

// إضافة الحضور عند إرسال النموذج
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'];
    $present = $_POST['present'];
    // إذا كان الطالب حاضرًا، absent سيكون 0، وإذا كان غائبًا، absent سيكون 1
    $absent = $present == 1 ? 0 : 1;
    $notes = $_POST['notes'] ?? '';  // الملاحظات اختيارية

    // إضافة الحضور
    $attendance->addAttendance($date, $student_id, $present, $absent, $notes);
    header("Location: attendance.php?date=" . $date);  // إعادة التوجيه إلى نفس الصفحة بعد إضافة الحضور
    exit;
}

// جلب الحضور بناءً على التاريخ
$attendance_records = $attendance->getAttendanceByDate($date);

// جلب الطلاب
$students = $student->getAll();

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الحضور - <?php echo htmlspecialchars($date); ?></title>
</head>
<body>
    <h2>تسجيل الحضور - <?php echo htmlspecialchars($date); ?></h2>

    <!-- زر العودة إلى الصفحة الرئيسية -->
    <form action="index.php" method="get" style="margin:10px 0">
        <button type="submit">العودة إلى الصفحة الرئيسية</button>
    </form>

    <!-- نموذج لاختيار التاريخ -->
    <form method="get" action="attendance.php" style="margin:10px 0">
        <label>تاريخ الحضور:</label>
        <input type="date" name="date" value="<?php echo htmlspecialchars($date); ?>" required>
        <button type="submit">عرض</button>
    </form>

    <h3>تسجيل الحضور:</h3>
    <!-- نموذج لتسجيل الحضور -->
    <form method="post" action="attendance.php" style="margin:10px 0">
        <label>اختر الطالب:</label>
        <select name="student_id" required>
            <option value="">اختر الطالب</option>
            <?php foreach ($students as $s) { ?>
                <option value="<?php echo htmlspecialchars($s['id']); ?>"><?php echo htmlspecialchars($s['name']); ?> (<?php echo htmlspecialchars($s['roll_number']); ?>)</option>
            <?php } ?>
        </select>

        <label>حضور:</label>
        <select name="present" required>
            <option value="1">حاضر</option>
            <option value="0">غائب</option>
        </select>

        <label>ملاحظات:</label>
        <input type="text" name="notes" placeholder="ملاحظات (اختياري)" style="width:260px">
        
        <button type="submit">تسجيل</button>
    </form>

    <h3>سجلات الحضور:</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>الطالب</th>
            <th>الرقم</th>
            <th>الحالة</th>
            <th>الملاحظات</th>
        </tr>

        <?php
        if (!empty($attendance_records)) {
            foreach ($attendance_records as $record) {
                $student_info = $student->getById($record['student_id']);  // جلب بيانات الطالب باستخدام ID
                $notes = isset($record['notes']) ? htmlspecialchars($record['notes']) : 'لا توجد ملاحظات';

                echo "<tr>";
                echo "<td>" . htmlspecialchars($student_info['name']) . "</td>";
                echo "<td>" . htmlspecialchars($student_info['roll_number']) . "</td>";
                echo "<td>" . ($record['present'] ? 'حاضر' : 'غائب') . "</td>";
                echo "<td>" . $notes . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>لا توجد سجلات لهذا التاريخ.</td></tr>";
        }
        ?>
    </table>
</body>
</html>
