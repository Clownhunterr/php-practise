<?php
// db_connect.php

$host = "localhost";
$user = "root";
$pass = "";
$dbName = "hospital_registry";

class Database {
    public $conn;

    public function __construct($host, $user, $pass, $dbName) {
        // Step 1: connect without selecting a database
        $this->conn = new mysqli($host, $user, $pass);

        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }

        // Step 2: create database if it doesn't exist
        $sql = "CREATE DATABASE IF NOT EXISTS $dbName";
        if (!$this->conn->query($sql)) {
            die("Error creating database: " . $this->conn->error);
        }

        // Step 3: select the database
        $this->conn->select_db($dbName);

        // Step 4: create table if it doesn't exist
        $sql = "CREATE TABLE IF NOT EXISTS newborns (
            baby_id INT AUTO_INCREMENT PRIMARY KEY,
            baby_name VARCHAR(100) NOT NULL,
            gender CHAR(1) NOT NULL,
            birth_weight DECIMAL(4,2) NOT NULL,
            ward_number VARCHAR(10) NOT NULL,
            admission_date DATE NOT NULL
        )";

        if (!$this->conn->query($sql)) {
            die("Error creating table: " . $this->conn->error);
        }
    }
}

$db = new Database($host, $user, $pass, $dbName);
$conn = $db->conn; // use $conn in other scripts via include/require
?>