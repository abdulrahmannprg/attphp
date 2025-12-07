<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../class/Student.php";
$student = new Student();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $student->delete($id);  // حذف الطالب باستخدام دالة delete من كلاس Student
}

header("Location: index.php");  // إعادة التوجيه إلى الصفحة الرئيسية بعد الحذف
exit;
?>
