<?php
if (session_status() === PHP_SESSION_NONE) session_start();

class Dbhelper
{
    private $conn;
    public function __construct()
    {
        $this->conn = new mysqli("localhost", "root", "", "apanel");
        if ($this->conn->connect_error) die("Connection failed");
        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql, $params = [], $types = "")
    {
        $stmt = $this->conn->prepare($sql);
        if (!empty($params)) $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt;
    }

    public function fetchAll($sql, $params = [], $types = "")
    {
        return $this->query($sql, $params, $types)->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function fetchOne($sql, $params = [], $types = "")
    {
        return $this->query($sql, $params, $types)->get_result()->fetch_assoc();
    }
}
$db = new Dbhelper();
