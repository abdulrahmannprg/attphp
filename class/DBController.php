<?php
class DBController {
    private $host = "localhost";
    private $user = "root";
    private $password = "";
    private $database = "my_database"; // تأكد من أن القاعدة هي my_database
    private $conn;

    public function __construct() {
        $this->conn = $this->connectDB();
    }

    function connectDB() {
        $conn = mysqli_connect($this->host, $this->user, $this->password, $this->database);
        if (!$conn) {
            die("Database connection failed: " . mysqli_connect_error());
        }
        mysqli_set_charset($conn, "utf8mb4");
        return $conn;
    }

    function runQuery($query, $param_type, $param_value_array) {
        $sql = $this->conn->prepare($query);
        if (!$sql) { die("Prepare failed: " . $this->conn->error); }

        // ربط المعاملات بالاستعلام
        if (empty($param_type)) {
            $param_type = "";
        }

        $this->bindQueryParams($sql, $param_type, $param_value_array);
        $sql->execute();
        $result = $sql->get_result();

        if ($result) {
            $resultset = [];
            while ($row = $result->fetch_assoc()) {
                $resultset[] = $row;
            }
            return $resultset;
        }
        return [];
    }

    function bindQueryParams($sql, $param_type, $param_value_array) {
        if (empty($param_type)) {
            return;
        }

        $param_value_reference[] = & $param_type;
        for ($i = 0; $i < count($param_value_array); $i++) {
            $param_value_reference[] = & $param_value_array[$i];
        }
        call_user_func_array(array($sql, 'bind_param'), $param_value_reference);
    }

    function insert($query, $param_type, $param_value_array) {
        $sql = $this->conn->prepare($query);
        if (!$sql) { die("Prepare failed: " . $this->conn->error); }
        $this->bindQueryParams($sql, $param_type, $param_value_array);
        $sql->execute();
        return $sql->insert_id;
    }

    function update($query, $param_type, $param_value_array) {
        $sql = $this->conn->prepare($query);
        if (!$sql) { die("Prepare failed: " . $this->conn->error); }
        $this->bindQueryParams($sql, $param_type, $param_value_array);
        $sql->execute();
    }

    // إضافة دالة delete لحذف البيانات
    function delete($query, $param_type, $param_value_array) {
        $sql = $this->conn->prepare($query);
        if (!$sql) { die("Prepare failed: " . $this->conn->error); }
        $this->bindQueryParams($sql, $param_type, $param_value_array);
        $sql->execute();
    }
}
?>
