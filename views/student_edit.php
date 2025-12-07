<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../class/Student.php";  // تضمين كلاس Student
$student = new Student();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $student_data = $student->getById($id);  // جلب بيانات الطالب حسب ID
} else {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $roll_number = $_POST['roll_number'];
    $class = $_POST['class'];

    // تحديث بيانات الطالب
    $student->edit($id, $name, $roll_number, $class);
    header("Location: index.php");  // إعادة التوجيه إلى الصفحة الرئيسية
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تعديل الطالب</title>
</head>
<body>
    <h2>تعديل بيانات الطالب</h2>
    <form method="post">
        <div>
            <label>الاسم:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($student_data['name']) ?>" required>
        </div>
        <div>
            <label>رقم الطالب:</label>
            <input type="text" name="roll_number" value="<?= htmlspecialchars($student_data['roll_number']) ?>" required>
        </div>
        <div>
            <label>الفصل:</label>
            <input type="text" name="class" value="<?= htmlspecialchars($student_data['class']) ?>" required>
        </div>
        <div>
            <button type="submit">تحديث</button>
        </div>
    </form>
</body>
</html>
