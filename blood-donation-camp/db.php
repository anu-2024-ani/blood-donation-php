<?php
$conn = mysqli_connect('localhost', 'root', '', 'blood');
if (!$conn) {
    error_log('Database connection failed: ' . mysqli_connect_error());
    die('Sorry, the site cannot reach the database right now.');
}