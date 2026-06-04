<?php
function db_connect() {
    static $conn;
    if (!isset($conn)) {
        $host = 'localhost';
        $user = 'root';
        $pass = '';
        $db = 'user_management';

        $conn = new mysqli($host, $user, $pass, $db);
        if ($conn->connect_error) {
            die('Database connection failed: ' . $conn->connect_error);
        }
        $conn->set_charset('utf8mb4');
    }
    return $conn;
}
