<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Blood Gallery</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}
body{
    background: url('https://images.unsplash.com/photo-1504439468489-c8920d796a29') center/cover no-repeat fixed;
    position:relative;
    color:white;
}
body::before{
    content:'';
    position:fixed;
    width:100%;
    height:100%;
    top:0;
    left:0;
    background: linear-gradient(135deg, rgba(0,0,0,0.9), rgba(120,0,0,0.85));
    z-index:-2;
}
body::after{
    content:'';
    position:fixed;
    width:700px;
    height:700px;
    background: radial-gradient(circle, rgba(255,0,0,0.5), transparent);
    top:-150px;
    right:-150px;
    filter: blur(120px);
    z-index:-1;
}
nav{
    display:flex;
    justify-content:space-between;
    padding:15px 50px;
    background: rgba(0,0,0,0.4);
    backdrop-filter: blur(12px);
}
nav h2{
    color:#ff1a1a;
    font-weight:700;
}
nav a{
    color:white;
    text-decoration:none;
    margin-left:20px;
    transition:0.3s;
}
nav a:hover{
    color:#ff1a1a;
}
.header{
    text-align:center;
    padding:40px 20px;
}
.header h1{
    font-size:48px;
    text-shadow:0 0 25px rgba(255,0,0,0.8);
}
.header p{
    opacity:0.8; /*Slightly faded text*/
}
.gallery{
    display:grid;
    grid-template-columns: repeat(auto-fit,minmax(280px,1fr)); /*Responsive layout automatically*/
    gap:25px;
    padding:30px;
}
.card{
    position:relative;
    border-radius:20px;
    overflow:hidden;
    transform:perspective(1000px); /*3D effect*/
}
.card img{
    width:100%;
    height:260px;
    object-fit:cover; /*no distortion*/
    transition:0.6s; /*Smooth animation*/
}
.card::before{ /*Hidden overlay*/
    content:'';
    position:absolute;
    width:100%;
    height:100%;
    background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
    opacity:0;
    transition:0.4s;
}
.text{
    position:absolute; /*Positioned over image*/
    bottom:15px;
    left:20px;
    opacity:0; /*Hidden initially*/
    transition:0.4s;
    font-size:18px;
}
.card:hover img{
    transform: scale(1.2) rotate(2deg); /*Image zooms + slightly rotates*/
}
.card:hover::before{
    opacity:1; /*Dark layer appears*/
}
.card:hover .text{
    opacity:1;  /*Text appears*/
} 
.card:hover{
    box-shadow:0 0 40px rgba(255,0,0,0.8);  /*Red glow on hover*/
}
.btn{
    display:block;
    width:240px;
    margin:40px auto;
    padding:14px;
    text-align:center;
    border-radius:40px;
    background: linear-gradient(45deg,#ff0000,#ff4d4d);
    text-decoration:none;
    color:white;
    font-weight:600;
    transition:0.3s;
}
.btn:hover{
    transform:scale(1.1);
    box-shadow:0 0 25px red;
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
<div class="header">
    <h1>Blood Donation Gallery ❤️</h1>
    <p>Moments that make humanity stronger</p>
</div>
<div class="gallery">
    <div class="card"><img src="https://images.unsplash.com/photo-1581594693702-fbdc51b2763b"><div class="text">Saving Lives</div></div>
    <div class="card"><img src="https://images.unsplash.com/photo-1603398938378-e54eab446dde"><div class="text">Donate Blood</div></div>
    <div class="card"><img src="https://images.unsplash.com/photo-1612277795421-9bc7706a4a34"><div class="text">Be a Hero</div></div>
    <div class="card"><img src="https://images.unsplash.com/photo-1579154204601-01588f351e67"><div class="text">Helping Hands</div></div>
    <div class="card"><img src="https://images.unsplash.com/photo-1584515933487-779824d29309"><div class="text">Care & Support</div></div>
    <div class="card"><img src="https://images.unsplash.com/photo-1615461066159-fea0960485d5"><div class="text">Life Matters</div></div>
</div>
<div class="header">
    <h2>Why This Gallery?</h2>
    <p>This gallery shows awareness and importance of blood donation.</p>
</div>
<a href="home.php" class="btn">Back to Home</a>
</body>
</html>

