<?php
session_start(); // بدء الجلسة

// إذا لم يكن المستخدم مسجلًا دخول، إعادة التوجيه إلى صفحة تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../class/User.php";  // تضمين كلاس User
require_once __DIR__ . "/../class/Student.php";  // تضمين كلاس Student
require_once __DIR__ . "/../class/Attendance.php";  // تضمين كلاس Attendance

$user = new User();
$student = new Student();
$attendance = new Attendance();

echo "<h1>مرحبًا " . $_SESSION['username'] . "</h1>";  // عرض اسم المستخدم
echo "<p>هذه هي الصفحة الرئيسية بعد تسجيل الدخول.</p>";

// التحقق من إذا كان المستخدم آدمن
if ($user->isAdmin()) {
    echo "<h2>إدارة الطلاب</h2>";
    echo "<a href='student_add.php'>إضافة طالب</a> | <a href='attendance.php'>عرض الحضور</a>";

    // عرض الطلاب في جدول
    $students = $student->getAll();  // جلب جميع الطلاب
    echo "<h3>قائمة الطلاب</h3>";
    echo "<table border='1' cellpadding='6' cellspacing='0'>
            <tr><th>الاسم</th><th>الرقم</th><th>الفصل</th><th>الإجراءات</th></tr>";

    foreach ($students as $s) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($s['name']) . "</td>";
        echo "<td>" . htmlspecialchars($s['roll_number']) . "</td>";
        echo "<td>" . htmlspecialchars($s['class']) . "</td>";
        echo "<td>
                <a href='student_edit.php?id=" . $s['id'] . "'>تعديل</a> | 
                <a href='student_delete.php?id=" . $s['id'] . "' onclick='return confirm(\"هل أنت متأكد من حذف هذا الطالب؟\")'>حذف</a>
              </td>";
        echo "</tr>";
    }
    echo "</table>";

} else {
    // للمستخدمين العاديين عرض الحضور فقط
    echo "<h2>عرض الحضور</h2>";
    echo "<a href='attendance.php'>عرض الحضور</a>";
}
?>
