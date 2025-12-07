<?php
session_start();  // بدء الجلسة

// تدمير الجلسة وتفريغ البيانات المخزنة
session_unset();    // تفريغ الجلسة
session_destroy();  // تدمير الجلسة

// توجيه المستخدم إلى صفحة تسجيل الدخول بعد الخروج
header("Location: login.php");
exit;
?>
