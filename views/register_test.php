<?php
require_once __DIR__ . "/../class/User.php";

$user = new User();

if ($user->register("admin", "123456", "admin")) {
    echo "تم إنشاء المستخدم بنجاح";
} else {
    echo "اسم المستخدم موجود";
}
