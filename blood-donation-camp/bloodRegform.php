<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Donation Camp Registration</title>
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
    flex-direction:column;
    justify-content:flex-start;
    align-items:center;
    min-height:85vh;
    padding:20px;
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
}
input{
    width:100%;
    padding:10px;
    margin:8px 0 12px;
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
    margin:6px 0 14px;
    cursor:pointer;
}
.btn{
    width:100%;
    padding:10px;
    border:none;
    border-radius:25px;
    background:#ff4d4d;
    color:white;
    font-weight:600;
    cursor:pointer;
}
.btn:hover{
    background:#ff1a1a;
}
.form-link{
    display:block;
    text-align:center;
    margin-top:12px;
    color:#ff4d4d;
    text-decoration:underline;
}
.row{
    display:flex;
    gap:20px;
}
.row div{
    flex:1;
}
select{
    width:100%;
    padding:10px;
    border-radius:10px;
    border:none;
    margin:8px 0 12px;
    color:#111;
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
    </div>
    <div class="container">
        <h2>Blood Donation Camp Registration</h2>
        <div class="card">
            <form action="connect.php" method="post" onsubmit="return validateForm()">
                <label for="fullname">Full Name:</label>
                <input type="text" id="fullname" name="fullname" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>

                <label for="confirm_password">Confirm Password:</label>
                <input type="password" id="confirm_password" name="confirm_password" required>

                <label class="checkbox">
                    <input type="checkbox" id="showPass" onclick="togglePassword()">
                    Show Password
                </label>

                <div class="row">
                    <div>
                        <label for="bloodgroup">Blood Group:</label>
                        <select id="bloodgroup" name="bloodgroup" required>
                            <option value="">Select Blood Group</option>
                            <option value="A+">A+</option>
                            <option value="A-">A-</option>
                            <option value="B+">B+</option>
                            <option value="B-">B-</option>
                            <option value="AB+">AB+</option>
                            <option value="AB-">AB-</option>
                            <option value="O+">O+</option>
                            <option value="O-">O-</option>
                        </select>
                    </div>
                    <div>
                        <label for="phone">Phone Number:</label>
                        <input type="text" id="phone" name="phone" required>
                    </div>
                </div>

                <label for="city">City:</label>
                <input type="text" id="city" name="city" required>

                <button type="submit" class="btn" name="Register">Register</button>
                <a class="form-link" href="login.php">Already have an account? Login Here</a>
            </form>
        </div>
    </div>

    <script>
    function togglePassword() {
        var p1 = document.getElementById("password");
        var p2 = document.getElementById("confirm_password");
        var show = document.getElementById("showPass").checked;
        var type = show ? "text" : "password";
        p1.type = type;
        p2.type = type;
    }

    function validateForm() {
        var p1 = document.getElementById("password").value;
        var p2 = document.getElementById("confirm_password").value;

        if (p1 !== p2) {
            alert("Passwords do not match!");
            return false;
        }
        return true;
    }
    </script>
</body>
</html>
