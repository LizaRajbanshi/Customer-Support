<?php
class Database {
    private $host = "localhost";
    private $db_name = "np02cs4s250017";
    private $username = "np02cs4s250017";
    private $password = "MFbhyDvx6X";
    public $conn;

    public function connect() {
        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name}",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->conn;
        } catch (PDOException $e) {
            die("Database connection failed");
        }
    }
}
