<?php
session_start();

// التأكد من أن المستخدم آدمن
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../class/Student.php";  // تضمين كلاس Student
$student = new Student();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $roll_number = $_POST['roll_number'];
    $class = $_POST['class'];

    // إضافة الطالب
    $student->add($name, $roll_number, $class);
    header("Location: index.php");  // إعادة التوجيه إلى الصفحة الرئيسية بعد إضافة الطالب
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إضافة طالب</title>
</head>
<body>
    <h2>إضافة طالب</h2>
    <form method="post">
        <div>
            <label>الاسم:</label>
            <input type="text" name="name" required>
        </div>
        <div>
            <label>رقم الطالب:</label>
            <input type="text" name="roll_number" required>
        </div>
        <div>
            <label>الفصل:</label>
            <input type="text" name="class" required>
        </div>
        <div>
            <button type="submit">إضافة</button>
        </div>
    </form>
</body>
</html>
