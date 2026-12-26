<?php
session_start();
$error = "";

if (isset($_POST['login'])) {
    require 'db.php';
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare(
        $conn,
        "SELECT Fullname, Email, Password FROM `blood donation` WHERE Email = ? LIMIT 1"
    );
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = $result ? mysqli_fetch_assoc($result) : null;
    mysqli_stmt_close($stmt);

    if ($row && password_verify($password, $row['Password'])) {
        session_regenerate_id(true);
        $_SESSION['email'] = $row['Email'];
        $_SESSION['name']  = $row['Fullname'];
        header("Location: dashboard.php");
        exit();
    }
    $error = "Wrong email or password.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Donation Camp Login</title>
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
}
.navbar a{
    color:white;
    text-decoration:none;
    margin-left:20px;
}
.navbar a:hover{
    color:#ff4d4d;
}
.container{
    display:flex;
    flex-direction:column;
    justify-content:flex-start;
    align-items:center;
    min-height:85vh;
    padding:30px 20px;
}
.container h2{
    margin-bottom:20px;
    text-align:center;
}
.card{
    width:400px;
    max-width:100%;
    padding:30px;
    border-radius:20px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(15px);
    box-shadow: 0 0 30px rgba(255,0,0,0.3);
    animation: fadeIn 0.8s ease-out;
}
@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(18px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}
input{
    width:100%;
    padding:10px 12px;
    margin:8px 0 14px;
    border:none;
    border-radius:10px;
    outline:none;
    color:#111;
}
input[type="checkbox"]{
    width:auto;
    margin:0;
}
.checkbox{
    display:flex;
    align-items:center;
    gap:8px;
    margin:4px 0 18px;
    cursor:pointer;
}
.btn{
    width:100%;
    padding:11px;
    border:none;
    border-radius:25px;
    background:#ff4d4d;
    color:white;
    font-weight:600;
    cursor:pointer;
    transition: background 0.2s ease, transform 0.2s ease;
}
.btn:hover{
    background:#ff1a1a;
    transform:scale(1.02);
}
a.register-link{
    display:block;
    text-align:center;
    margin-top:14px;
    color:#ff4d4d;
    text-decoration:underline;
}
a.register-link:hover{
    color:#ff8080;
}
.error{
    color:#ff8a8a;
    text-align:center;
    margin-bottom:12px;
}
</style>
</head>
<body>
    <div class="navbar">
        <div class="logo">BloodLink</div>
        <div>
            <a href="home.php">Home</a>
            <a href="gallery.php">Gallery</a>
            <a href="about.php">About</a>
        </div>
    </div>

    <div class="container">
        <h2>Blood Donation Camp Login</h2>
        <div class="card">
            <?php if ($error !== ""): ?>
                <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <form action="login.php" method="post">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>

                <label class="checkbox">
                    <input type="checkbox" id="showPass" onclick="togglePassword()">
                    Show Password
                </label>

                <button type="submit" class="btn" name="login">Login</button>
                <a class="register-link" href="bloodRegform.php">Don't have an account? Register Here</a>
            </form>
        </div>
    </div>

    <script>
    function togglePassword() {
        var p1 = document.getElementById("password");
        var show = document.getElementById("showPass").checked;
        p1.type = show ? "text" : "password";
    }
    </script>
</body>
</html>
