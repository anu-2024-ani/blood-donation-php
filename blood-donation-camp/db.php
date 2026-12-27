<?php
$conn = mysqli_connect('localhost', 'root', '', 'blood');

if (!isset($conn) || !$conn) {
    error_log("DB connection failed: " . mysqli_connect_error());
    exit("Service temporarily unavailable.");
}

mysqli_set_charset($conn, 'utf8mb4');
