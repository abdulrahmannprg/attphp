<?php
session_start(); // تأكد من بدء الجلسة

// إذا كان المستخدم قد قام بتسجيل الدخول مسبقًا، يتم توجيهه إلى الصفحة الرئيسية مباشرة
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");  // إذا كان مسجل دخول، توجهه إلى الصفحة الرئيسية
    exit;
}

require_once __DIR__ . "/../class/User.php";  // تضمين كلاس User للتحقق من البيانات

$user = new User();  // إنشاء كائن من كلاس User
$error = "";  // متغير لتخزين رسالة الخطأ في حالة البيانات غير صحيحة

// التحقق من البيانات عند إرسال النموذج
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? "");
    $password = trim($_POST['password'] ?? "");

    // محاولة تسجيل الدخول باستخدام البيانات المدخلة
    if ($user->login($username, $password)) {
        // إذا كانت البيانات صحيحة، توجيه المستخدم إلى الصفحة الرئيسية
        header("Location: index.php");  // بعد تسجيل الدخول، يتم توجيه المستخدم إلى الصفحة الرئيسية
        exit;
    } else {
        // إذا كانت البيانات غير صحيحة
        $error = "البيانات المدخلة غير صحيحة!";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
</head>
<body>
    <h2>تسجيل الدخول</h2>
    <!-- نموذج تسجيل الدخول -->
    <form method="post">
        <div>
            <label>اسم المستخدم:</label>
            <input type="text" name="username" required>
        </div>
        <div>
            <label>كلمة المرور:</label>
            <input type="password" name="password" required>
        </div>
        <div>
            <button type="submit">دخول</button>
        </div>
    </form>

    <!-- عرض رسالة الخطأ إذا كانت البيانات غير صحيحة -->
    <?php if ($error): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>
</body>
</html>
