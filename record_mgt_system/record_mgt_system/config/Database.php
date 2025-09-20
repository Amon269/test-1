<?php
namespace Config;

class Database {
    private $host = 'localhost';
    private $username = 'root';
    private $password = '';
    private $db_name = 'org_records';
    public $conn;

    public function getConnection(){
        $this->conn = null;
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conn = new \mysqli($this->host, $this->username, $this->password, $this->db_name);
            $this->conn->set_charset("utf8mb4");
        } catch(\mysqli_sql_exception $e){
            die("Database connection error: " . $e->getMessage());
        }
        return $this->conn;
    }

    public function closeConnection(){
        if ($this->conn) {
            $this->conn->close();
            $this->conn = null;
        }
    }
}
