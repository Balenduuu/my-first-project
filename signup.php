<?php
session_start();
require_once("config/connect.php");

$error = "";

if(isset($_POST['signup'])){

    $fullname   = trim($_POST['fullname']);
    $username   = trim($_POST['username']);
    $department = trim($_POST['department']);
    $password   = trim($_POST['password']);

    if(empty($fullname) || empty($username) || empty($department) || empty($password)){
        $error = "All fields are required!";
    } else {

        $check = mysqli_prepare($conn, "SELECT id FROM users WHERE username=?");
        mysqli_stmt_bind_param($check, "s", $username);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if(mysqli_stmt_num_rows($check) > 0){

            $error = "Username already exists!";

        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare($conn, 
                "INSERT INTO users (fullname, username, department, password, role) 
                 VALUES (?, ?, ?, ?, 'student')"
            );

            mysqli_stmt_bind_param($stmt, "ssss", 
                $fullname, 
                $username, 
                $department, 
                $hashed_password
            );

            if(mysqli_stmt_execute($stmt)){
                header("Location: signin.php");
                exit();
            } else {
                $error = "Database error!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Sign Up | Study Material Portal</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Segoe UI", sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    overflow:hidden;
}

body::before{
    content:"";
    position:absolute;
    width:600px;
    height:600px;
    background:radial-gradient(circle,#00f5ff33,transparent);
    animation:move 8s infinite alternate ease-in-out;
}

@keyframes move{
    from{transform:translate(-200px,-200px);}
    to{transform:translate(200px,200px);}
}

.signup-container{
    width:380px;
    padding:40px 30px;
    border-radius:20px;
    backdrop-filter:blur(20px);
    background:rgba(255,255,255,0.08);
    box-shadow:0 20px 40px rgba(0,0,0,0.4);
    text-align:center;
    color:white;
    animation:fadeIn 1s ease;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(40px);}
    to{opacity:1; transform:translateY(0);}
}

.signup-container h2{
    margin-bottom:25px;
    font-size:26px;
    font-weight:600;
}

.input-group{
    margin-bottom:18px;
    text-align:left;
}

.input-group label{
    font-size:14px;
    display:block;
    margin-bottom:6px;
}

.input-group input,
.input-group select{
    width:100%;
    padding:10px;
    border:none;
    border-radius:8px;
    outline:none;
    background:rgba(255,255,255,0.15);
    color:white; /* text typed will be white */
}

/* dropdown list text black */
.input-group select option{
    color:black;
}

.input-group input::placeholder{
    color:white;
}

.signup-btn{
    width:100%;
    padding:12px;
    margin-top:10px;
    border:none;
    border-radius:8px;
    background:linear-gradient(45deg,#00c6ff,#0072ff);
    color:black;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

.signup-btn:hover{
    transform:scale(1.05);
    box-shadow:0 10px 20px rgba(0,0,0,0.4);
}

.error{
    background:#ff4d4d;
    padding:8px;
    margin-bottom:15px;
    border-radius:6px;
    font-size:14px;
}

.bottom-text{
    margin-top:20px;
    font-size:14px;
}

.bottom-text a{
    color:#00f5ff;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="signup-container">
    <h2>Create Account</h2>

    <?php if($error != "") echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <div class="input-group">
            <label>Full Name</label>
            <input type="text" name="fullname" required>
        </div>

        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>

        <div class="input-group">
            <label>Department</label>
            <select name="department" required>
                <option value="">Select Department</option>
                <option value="BVoc Web Technology">BVoc Web Technology</option>
                <option value="Computer Science">Computer Science</option>
                <option value="English">English</option>
                <option value="Mathematics">Mathematics</option>
                <option value="Psychology">Psychology</option>
                <option value="Zoology">Zoology</option>
                <option value="Botany">Botany</option>
            </select>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" name="signup" class="signup-btn">Sign Up</button>
    </form>

    <div class="bottom-text">
        Already have an account? <a href="signin.php">Sign In</a>
    </div>
</div>

</body>
</html>