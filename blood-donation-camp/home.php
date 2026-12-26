<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BloodLink | Save Lives</title>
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
}
.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 50px;
    backdrop-filter: blur(10px);
    background: rgba(255,255,255,0.05);
    border-bottom:1px solid rgba(255,255,255,0.1); /*Thin line below navbar*/
    position:sticky; /*navbar stays at top when scrolling*/
    top:0;
    z-index:100; /*keeps it above everything*/
}
.logo{
    font-size:22px;
    font-weight:600;
    color:#ff4d4d;
}
.nav-links a{
    margin:0 15px;
    text-decoration:none;
    color:white;
    transition:0.3s;
}
.nav-links a:hover{
    color:#ff4d4d;
}
.nav-btn a{
    margin-left:10px;
    padding:8px 18px;
    border-radius:20px;
    text-decoration:none;
    font-size:14px;
}
.login{
    border:1px solid #ff4d4d; /*Outline button*/
    color:#ff4d4d;
}
.signup{
    background:#ff4d4d; /*Filled button*/
    color:white;
}
.hero{
    height:90vh;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    background:url('https://images.unsplash.com/photo-1612277795421-9bc7706a4a34') center/cover no-repeat;
    position:relative;
}
.hero::after{
    content:'';
    position:absolute;
    width:100%;
    height:100%;
    background: rgba(0,0,0,0.7);
}
.hero-content{
    position:relative;
    z-index:2;
}
.hero h1{
    animation: fadeIn 2s ease-in-out;
}
@keyframes fadeIn{ /*Fade + slide up*/
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}
.hero p{
    margin:15px 0;
    font-size:18px;
}
.hero a{
    display:inline-block;
    margin-top:15px;
    padding:12px 30px;
    background:#ff4d4d;
    border-radius:30px;
    text-decoration:none;
    color:white;
    transition:0.3s;
}
.hero a:hover{
    transform:scale(1.1);
    box-shadow:0 0 20px #ff4d4d;
}
.section{
    padding:70px 30px;
    text-align:center;
}
.section h2{
    font-size:32px;
    margin-bottom:40px;
}
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}
.card{
    padding:25px;
    border-radius:15px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(10px);
    border:1px solid rgba(255,255,255,0.1);
    transition:0.4s;
}
.card:hover{
    transform: translateY(-10px) scale(1.03);
    box-shadow:0 0 25px rgba(255,0,0,0.4);
}
.card h3{
    color:#ff4d4d;
    margin-bottom:10px;
}
.footer{
    text-align:center;
    padding:20px;
    background: rgba(0,0,0,0.6);
    margin-top:30px;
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
    </div>
    <div class="nav-btn">
        <a href="login.php" class="login">Login</a>
        <a href="bloodRegform.php" class="signup">Sign Up</a>
    </div>
</div>
<div class="hero">
    <div class="hero-content">
        <h1>Donate Blood ❤️ Save Lives</h1>
        <p>One donation can make a lifetime difference</p>
        <a href="bloodRegform.php">Become a Donor</a>
    </div>
</div>
<div class="section">
    <h2>Why Donate Blood?</h2>
    <p>Blood donation helps save lives during emergencies, surgeries, and treatments. 
    It is a simple step that can make a big difference. Even one unit of blood can help up to 3 people in emergencies.</p>
</div>
<div class="section">
    <h2>Donation Journey</h2>
    <div class="cards">
        <div class="card">
            <h3>Register</h3>
            <p>Quick sign-up to become a donor.</p>
        </div>
<div class="card">
            <h3>Health Check</h3>
            <p>Ensure safety with basic screening.</p>
        </div>
        <div class="card">
            <h3>Donate</h3>
            <p>Simple and safe blood donation.</p>
        </div>
        <div class="card">
            <h3>Relax</h3>
            <p>Take rest and refreshments.</p>
        </div>
        <div class="card">
            <h3>Testing</h3>
            <p>Blood is tested before use.</p>
        </div>
        <div class="card">
            <h3>Impact</h3>
            <p>Your blood saves lives ❤️</p>
        </div>
    </div>
</div>
</body>
</html>