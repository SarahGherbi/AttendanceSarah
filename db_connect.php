<?php
require_once 'config.php';

function db_connect() {
    static $conn = null;
    if ($conn !== null) return $conn;

    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        // log error and stop
        error_log("DB connect error: " . $conn->connect_error);
        die("Database connection failed.");
    }
    // set charset
    $conn->set_charset("utf8mb4");
    return $conn;
}
