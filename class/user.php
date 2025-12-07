<?php
require_once __DIR__ . "/DBController.php";  // تأكد من استيراد DBController.php

class User {
    private $db_handle;

    public function __construct() {
        $this->db_handle = new DBController();
    }

    // دالة التسجيل للمستخدمين الجدد
    public function register($username, $password, $role) {
        // تحقق من وجود المستخدم قبل الإضافة
        $query = "SELECT * FROM users WHERE username = ? LIMIT 1";
        $paramType = "s";
        $paramValue = array($username);
        $result = $this->db_handle->runQuery($query, $paramType, $paramValue);

        // إذا كان المستخدم موجودًا بالفعل
        if (count($result) > 0) {
            return false;  // المستخدم موجود بالفعل
        }

        // تشفير كلمة المرور
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // استعلام لإضافة المستخدم الجديد
        $query = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
        $paramType = "sss";
        $paramValue = array($username, $passwordHash, $role);

        return $this->db_handle->insert($query, $paramType, $paramValue);
    }

    // دالة تسجيل الدخول
    public function login($username, $password) {
        // استعلام لاستخراج بيانات المستخدم بناءً على اسم المستخدم
        $query = "SELECT * FROM users WHERE username = ? LIMIT 1";
        $paramType = "s";
        $paramValue = array($username);
        $result = $this->db_handle->runQuery($query, $paramType, $paramValue);

        // تحقق من وجود المستخدم في قاعدة البيانات
        if (count($result) > 0) {
            $user = $result[0];
            // تحقق من كلمة المرور باستخدام password_verify
            if (password_verify($password, $user['password'])) {
                // تخزين بيانات الجلسة
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                return true;
            }
        }
        return false;  // في حال كانت البيانات غير صحيحة
    }

    // دالة للتحقق إذا كان المستخدم آدمن
    public function isAdmin() {
        return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
    }

    // دالة لتسجيل الخروج
    public function logout() {
        session_unset();  // إلغاء كل المتغيرات المخزنة في الجلسة
        session_destroy(); // تدمير الجلسة
    }
}
?>
