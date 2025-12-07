<?php
class Attendance {
    private $db_handle;

    public function __construct() {
        $this->db_handle = new DBController();
    }

    public function addAttendance($attendance_date, $student_id, $present, $absent) {
        $query = "INSERT INTO tbl_attendance (attendance_date, student_id, present, absent) VALUES (?, ?, ?, ?)";
        $paramType = "siii";
        $paramValue = array($attendance_date, $student_id, $present, $absent);
        return $this->db_handle->insert($query, $paramType, $paramValue);
    }

    public function getAttendanceByDate($attendance_date) {
        $query = "SELECT * FROM tbl_attendance WHERE attendance_date = ?";
        $paramType = "s";
        $paramValue = array($attendance_date);
        return $this->db_handle->runQuery($query, $paramType, $paramValue);
    }
}
?>
