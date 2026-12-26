<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Blood Donation</title>
<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box; /*Makes layout easier*/
    font-family:'Poppins',sans-serif;
}
body{
    background: url('https://images.unsplash.com/photo-1496307042754-b4aa456c4a2d') center/cover no-repeat fixed;
    color:white;
    position:relative; /*needed for layering*/
    min-height:100vh;
}
body::before{ /*This creates a dark transparent layer over background image*/
    content:'';
    position:fixed; /*covers full screen*/
    width:100%;
    height:100%;
    background: linear-gradient(135deg, rgba(0,0,0,0.9), rgba(120,0,0,0.85)); /*dark + red tint*/
    top:0;
    left:0;
    z-index:-2; /*stays behind content*/
}
body::after{ /*Creates red glowing blur*/
    content:'';
    position:fixed;
    width:600px;
    height:600px;
    background: radial-gradient(circle, rgba(255,0,0,0.5), transparent); /*circular light*/
    bottom:-150px;
    left:-150px;
    filter: blur(120px); /*soft glow*/
    z-index:-1;
}
nav{ /*Logo left links right*/
    display:flex;
    justify-content:space-between;
    padding:15px 50px;
    background: rgba(0,0,0,0.4); 
    backdrop-filter: blur(10px); /*Glass effect navbar*/
}
nav h2{ 
    color:#ff1a1a;  /*Red logo*/
}
nav a{
    color:white;
    text-decoration:none;
    margin-left:20px;
}
nav a:hover{
    color:#ff1a1a;  /*red links*/
}
.wrapper{  /*This perfectly centers the card*/
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:90vh;
    padding:20px;
}
.card{ /*Big content box*/
    max-width:900px;
    padding:40px;
    border-radius:20px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(15px); /*Glass effect*/
    box-shadow: 0 0 40px rgba(255,0,0,0.3); /*Red glow shadow*/
    animation: slideUp 1s ease; /*When page loads card moves up smoothly*/
}
@keyframes slideUp{ /*This creates smooth entrance effect*/
    from{
        opacity:0;
        transform: translateY(40px);
    }
    to{
        opacity:1;
        transform: translateY(0);
    }
}
h1{ /*Big glowing heading*/
    font-size:38px;
    margin-bottom:20px;
    text-shadow:0 0 20px rgba(255,0,0,0.8);
}
p{
    line-height:1.8; /*Makes text readable*/
    margin-bottom:20px;
    font-size:16px;
}
h3{
    color:#ff4d4d; /*Red highlight titles*/
    margin-top:10px;
}
.highlight{  /*Used for important words*/
    color:#ff4d4d;
    font-weight:600;
}
.btn{
    display:inline-block;
    margin-top:20px;
    padding:12px 30px;
    border-radius:30px;
    background: linear-gradient(45deg,#ff0000,#ff4d4d); /*Gradient red button*/
    color:white;
    text-decoration:none;
    font-weight:600;
    transition:0.3s; /*Smooth animation*/
}
.btn:hover{ /*Button grows and glows*/
    transform:scale(1.1);
    box-shadow:0 0 20px red;
}
@media(max-width:600px){ /*Runs only on small screens*/
    .card{ /*Makes UI smaller for phones*/
        padding:25px;
    }
    h1{
        font-size:28px;
    }
}
</style>
</head>
<body>
<nav>
    <h2>BloodLink</h2>
    <div>
        <a href="home.php">Home</a>
        <a href="gallery.php">Gallery</a>
        <a href="about.php">About</a>
    </div>
</nav>
<div class="wrapper">
    <div class="card">
        <h1>About Blood Donation ❤️</h1>
            <p>
            <span class="highlight">Blood donation</span> is one of the most powerful ways to save lives. 
            A single donation can help multiple patients in emergency situations.
            </p>
        <h3>Our Mission</h3>
        <p>
            Our mission is to ensure that no life is lost due to lack of blood. 
            We aim to build a strong network of donors and make blood accessible 
            anytime, anywhere.
        </p>
        <a href="home.php" class="btn">Back to Home</a>
    </div>
</div>
</body>
</html>