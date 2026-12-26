<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}
$name = $_SESSION['name'] ?? 'Donor';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}
body{
    background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    color:white;
    min-height:100vh;
}
.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 50px;
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(10px);
}
.logo{
    color:#ff4d4d;
    font-weight:600;
    letter-spacing:1px;
    white-space:nowrap;
}
.nav-links{
    display:flex;
    align-items:center;
    gap:20px;
    white-space:nowrap;
}
.navbar a{
    color:white;
    text-decoration:none;
    white-space:nowrap;
}
.navbar a:hover{
    color:#ff4d4d;
}
.container{
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:85vh;
    padding:20px;
}
.card{
    width:400px;
    max-width:100%;
    padding:30px;
    border-radius:20px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(15px);
    box-shadow: 0 0 30px rgba(255,0,0,0.3);
    text-align:center;
    animation: fadeIn 0.8s ease-out;
}
@keyframes fadeIn{
    from{ opacity:0; transform:translateY(18px); }
    to{ opacity:1; transform:translateY(0); }
}
.card h2{
    margin-bottom:15px;
}
.card p{
    margin-bottom:20px;
}
.btn{
    display:inline-block;
    padding:10px 20px;
    border:none;
    border-radius:25px;
    background:#ff4d4d;
    color:white;
    cursor:pointer;
    text-decoration:none;
}
.btn:hover{
    background:#ff1a1a;
}
</style>
</head>
<body>
<div class="navbar">
    <div class="logo">BloodLink</div>
    <div class="nav-links">
        <a href="home.php">Home</a>
        <a href="gallery.php">Gallery</a>
        <a href="about.php">About</a>
        <a href="logout.php">Logout</a>
    </div>
</div>
<div class="container">
    <div class="card">
        <h2>Welcome <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?> ❤️</h2>
        <p>You are successfully logged in.</p>
        <a class="btn" href="logout.php">Logout</a>
    </div>
</div>
</body>
</html>
