<?php
session_start();
include("config/connect.php");

if(!isset($_SESSION['userid'])){
    header("Location: signin.php");
    exit();
}

$user_id = $_SESSION['userid'];
$message = "";

/* UPDATE PROFILE */
if(isset($_POST['update'])){

    $fullname = mysqli_real_escape_string($conn,$_POST['fullname']);
    $username = mysqli_real_escape_string($conn,$_POST['username']);

    $photo = $_FILES['photo']['name'];

    if(!empty($photo)){
        $tmp = $_FILES['photo']['tmp_name'];
        move_uploaded_file($tmp,"uploads/".$photo);

        mysqli_query($conn,"UPDATE users 
                            SET fullname='$fullname',
                                username='$username',
                                photo='$photo'
                            WHERE id='$user_id'");
    } else {
        mysqli_query($conn,"UPDATE users 
                            SET fullname='$fullname',
                                username='$username'
                            WHERE id='$user_id'");
    }

    $message = "<div class='success'>✔ Profile Updated Successfully</div>";
}

/* FETCH USER DATA */
$result = mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'");
$row = mysqli_fetch_assoc($result);

$profilePhoto = !empty($row['photo']) ? "uploads/".$row['photo'] : "https://via.placeholder.com/150";
?>

<!DOCTYPE html>
<html>
<head>
<title>Profile | Study Portal</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    min-height:100vh;
    background:linear-gradient(120deg,#0f2027,#203a43,#2c5364);
    display:flex;
    justify-content:center;
    align-items:center;
    overflow:hidden;
    position:relative;
}

/* Floating Orbs */
.orb{
    position:absolute;
    border-radius:50%;
    filter:blur(90px);
    opacity:0.6;
    animation:float 8s infinite alternate ease-in-out;
}

.orb1{
    width:420px;height:420px;
    background:#00c6ff;
    top:-150px;left:-120px;
}

.orb2{
    width:350px;height:350px;
    background:#ff00cc;
    bottom:-150px;right:-120px;
    animation-duration:10s;
}

@keyframes float{
    from{transform:translateY(0);}
    to{transform:translateY(40px);}
}

/* Profile Card */
.container{
    width:100%;
    max-width:550px;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(25px);
    border-radius:25px;
    padding:45px;
    box-shadow:0 25px 60px rgba(0,0,0,0.5);
    animation:fadeUp 1s ease;
    z-index:2;
}

@keyframes fadeUp{
    from{opacity:0;transform:translateY(60px);}
    to{opacity:1;transform:translateY(0);}
}

h2{
    text-align:center;
    color:#fff;
    margin-bottom:30px;
}

/* Profile Image */
.profile-img{
    width:140px;
    height:140px;
    border-radius:50%;
    object-fit:cover;
    display:block;
    margin:0 auto 20px;
    border:4px solid rgba(255,255,255,0.3);
    transition:0.4s;
}

.profile-img:hover{
    transform:scale(1.05);
    box-shadow:0 0 20px #00c6ff;
}

/* Form */
.form-group{
    margin-bottom:20px;
}

label{
    color:#ddd;
    font-size:13px;
    margin-bottom:6px;
    display:block;
}

input{
    width:100%;
    padding:14px 18px;
    border-radius:12px;
    border:1px solid rgba(255,255,255,0.2);
    background:rgba(255,255,255,0.12);
    color:#fff;
    transition:0.3s;
}

input:focus{
    border-color:#00c6ff;
    box-shadow:0 0 10px #00c6ff;
    background:rgba(255,255,255,0.18);
    outline:none;
}

/* File Upload */
.file-box{
    border:2px dashed rgba(255,255,255,0.4);
    padding:20px;
    border-radius:15px;
    text-align:center;
    color:#bbb;
    cursor:pointer;
    transition:0.3s;
}

.file-box:hover{
    background:rgba(255,255,255,0.1);
    transform:scale(1.02);
}

.file-box input{
    display:none;
}

/* Button */
button{
    width:100%;
    padding:15px;
    border:none;
    border-radius:35px;
    background:linear-gradient(90deg,#00c6ff,#0072ff,#00c6ff);
    background-size:200%;
    color:#fff;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition:0.4s;
}

button:hover{
    background-position:right;
    transform:translateY(-3px);
    box-shadow:0 15px 30px rgba(0,0,0,0.4);
}

/* Message */
.success{
    background:#00c853;
    padding:12px;
    border-radius:10px;
    text-align:center;
    margin-bottom:15px;
    color:#fff;
}

.back{
    text-align:center;
    margin-top:25px;
}

.back a{
    color:#00c6ff;
    text-decoration:none;
    font-size:14px;
}
</style>
</head>
<body>

<div class="orb orb1"></div>
<div class="orb orb2"></div>

<div class="container">

    <h2>Your Profile</h2>

    <?php echo $message; ?>

    <img src="<?php echo $profilePhoto; ?>" class="profile-img">

    <form method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="fullname"
                   value="<?php echo $row['fullname']; ?>" required>
        </div>

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username"
                   value="<?php echo $row['username']; ?>" required>
        </div>

        <div class="form-group">
            <label>Change Profile Photo</label>
            <label class="file-box">
                Click to Upload New Photo
                <input type="file" name="photo">
            </label>
        </div>

        <button type="submit" name="update">Update Profile</button>

    </form>

    <div class="back">
        <a href="home.php">← Back to Home</a>
    </div>

</div>

</body>
</html>