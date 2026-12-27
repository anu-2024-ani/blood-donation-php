<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Register'])) {
    require 'db.php';

    if (!isset($conn) || !$conn) {
        die("Connection Failed: " . mysqli_connect_error());
    }

    $name     = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    $bgroup   = trim($_POST['bloodgroup'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $city     = trim($_POST['city'] ?? '');

    if ($password !== $confirm) {
        echo "Passwords do not match!";
        exit();
    }

    $allowedGroups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL)
        || !in_array($bgroup, $allowedGroups, true)
        || !preg_match('/^\d{10}$/', $phone)
        || strlen($password) < 8
        || $name === ''
        || $city === ''
    ) {
        echo "Please check your details: valid email, 10-digit phone, password of at least 8 characters.";
        exit();
    }

    // Does this email already exist?
    $check = mysqli_prepare($conn, "SELECT 1 FROM `blood donation` WHERE Email = ? LIMIT 1");
    mysqli_stmt_bind_param($check, "s", $email);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);

    if (mysqli_stmt_num_rows($check) > 0) {
        mysqli_stmt_close($check);
        mysqli_close($conn);
        echo "This email is already registered.";
        exit();
    }
    mysqli_stmt_close($check);

    // Save the donor
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO `blood donation` (Fullname, Email, Password, Bloodgroup, Ph_Number, City)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "ssssss", $name, $email, $hashed_password, $bgroup, $phone, $city);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        session_regenerate_id(true);
        $_SESSION['email'] = $email;
        $_SESSION['name']  = $name;
        header("Location: dashboard.php");
        exit();
    }

    $err = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    error_log($err);
    echo "Registration failed. Please try again.";
}
