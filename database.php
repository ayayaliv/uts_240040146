<?php
//240040146_Dewa Ayu Dwicahya Dewanti
class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = ""; 
    private $db   = "db_inventaris";
    protected mysqli $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->db);
        
        if ($this->conn->connect_error) {
            die("Koneksi Database Gagal: " . $this->conn->connect_error);
        }
    }
}
?>