<?php
require_once __DIR__ . "/DBController.php";  // تضمين DBController بشكل صحيح

class Student {
    private $db_handle;

    // بناء الكلاس
    public function __construct() {
        $this->db_handle = new DBController();  // استخدام DBController هنا
    }

    // جلب جميع الطلاب
    public function getAll() {
        $query = "SELECT * FROM tbl_student ORDER BY id";  // استعلام لاختيار جميع الطلاب
        return $this->db_handle->runQuery($query, "", []);  // لا نحتاج إلى معلمات في SELECT
    }

    // جلب طالب حسب ID
    public function getById($id) {
        $query = "SELECT * FROM tbl_student WHERE id = ? LIMIT 1";
        $param_type = "i";  // نوع المعامل (عدد صحيح)
        $param_value = array($id);
        $result = $this->db_handle->runQuery($query, $param_type, $param_value);
        return $result[0] ?? null;
    }

    // إضافة طالب
    public function add($name, $roll_number, $class) {
        $query = "INSERT INTO tbl_student (name, roll_number, class) VALUES (?, ?, ?)";
        $param_type = "sss";  // نوع المعاملات (نص نص نص)
        $param_value = array($name, $roll_number, $class);
        return $this->db_handle->insert($query, $param_type, $param_value);
    }

    // تعديل بيانات طالب
    public function edit($id, $name, $roll_number, $class) {
        $query = "UPDATE tbl_student SET name = ?, roll_number = ?, class = ? WHERE id = ?";
        $param_type = "sssi";  // نوع المعاملات (نص نص نص عدد صحيح)
        $param_value = array($name, $roll_number, $class, $id);
        $this->db_handle->update($query, $param_type, $param_value);
    }

    // حذف طالب
    public function delete($id) {
        $query = "DELETE FROM tbl_student WHERE id = ?";
        $param_type = "i";  // نوع المعامل (عدد صحيح)
        $param_value = array($id);
        $this->db_handle->delete($query, $param_type, $param_value);  // استخدام دالة delete
    }
}
?>
