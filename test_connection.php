<?php
require_once "db_connect.php";

$conn = connectDB();

if ($conn) {
    echo "<h3>Connection successful ✓</h3>";
} else {
    echo "<h3>Connection failed ✗</h3>";
}
