<?php
class Database {
    private $host = "localhost"; // Replace with your database host
    private $db_name = "philex_properties"; // Replace with your database name
    private $username = "root"; // Replace with your database username
    private $password = ""; // Replace with your database password
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>
