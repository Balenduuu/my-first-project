<?php
session_start();
require_once("config/connect.php");

$error = "";

/* If already logged in redirect */
if(isset($_SESSION['userid'])){
    if(isset($_SESSION['role']) && $_SESSION['role'] == "admin"){
        header("Location: admin.php");
        exit();
    }
    header("Location: home.php");
    exit();
}

if(isset($_POST['signin'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if(empty($username) || empty($password)){
        $error = "All fields are required!";
    } 
    else {

        $stmt = mysqli_prepare($conn,"SELECT id, fullname, username, password, role, department FROM users WHERE username=?");

        if($stmt){

            mysqli_stmt_bind_param($stmt,"s",$username);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if(mysqli_num_rows($result) == 1){

                $row = mysqli_fetch_assoc($result);

                if(password_verify($password,$row['password'])){

                    session_regenerate_id(true);

                    $_SESSION['userid']     = $row['id'];
                    $_SESSION['username']   = $row['username'];
                    $_SESSION['fullname']   = $row['fullname'];
                    $_SESSION['role']       = $row['role'];
                    $_SESSION['department'] = $row['department'];

                    if($row['role'] == "admin"){
                        header("Location: admin.php");
                    } else {
                        header("Location: home.php");
                    }

                    exit();

                } else {
                    $error = "Invalid Password!";
                }

            } else {
                $error = "Username Not Found!";
            }

            mysqli_stmt_close($stmt);

        } else {
            $error = "Database Error!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Sign In | Study Portal</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{
    min-height:100vh;
    background:linear-gradient(120deg,#0f2027,#203a43,#2c5364);
    display:flex;
    justify-content:center;
    align-items:center;
    overflow:hidden;
    position:relative;
}
.orb{position:absolute;border-radius:50%;filter:blur(90px);opacity:0.6;animation:float 8s infinite alternate ease-in-out;}
.orb1{width:420px;height:420px;background:#00c6ff;top:-150px;left:-150px;}
.orb2{width:350px;height:350px;background:#ff00cc;bottom:-150px;right:-150px;animation-duration:10s;}
@keyframes float{from{transform:translateY(0);}to{transform:translateY(40px);}}
.container{
    width:100%;
    max-width:420px;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(25px);
    border-radius:25px;
    padding:45px;
    box-shadow:0 25px 60px rgba(0,0,0,0.5);
    animation:fadeUp 1s ease;
    z-index:2;
}
@keyframes fadeUp{from{opacity:0;transform:translateY(60px);}to{opacity:1;transform:translateY(0);}}
h2{text-align:center;color:#fff;margin-bottom:35px;font-weight:600;letter-spacing:1px;}
.error{background:#ff4b2b;padding:10px;border-radius:10px;margin-bottom:15px;text-align:center;color:#fff;}
.form-group{margin-bottom:22px;}
label{color:#ddd;font-size:13px;margin-bottom:6px;display:block;}
input{
    width:100%;padding:14px 18px;border-radius:12px;
    border:1px solid rgba(255,255,255,0.2);
    background:rgba(255,255,255,0.12);color:#fff;transition:0.3s;
}
input:focus{border-color:#00c6ff;box-shadow:0 0 10px #00c6ff;background:rgba(255,255,255,0.18);outline:none;}
button{
    width:100%;padding:15px;border:none;border-radius:35px;
    background:linear-gradient(90deg,#00c6ff,#0072ff,#00c6ff);
    background-size:200%;color:#fff;font-size:16px;font-weight:600;
    cursor:pointer;transition:0.4s;
}
button:hover{background-position:right;transform:translateY(-3px);box-shadow:0 15px 30px rgba(0,0,0,0.4);}
.links{text-align:center;margin-top:20px;}
.links a{color:#00c6ff;text-decoration:none;font-size:14px;}
</style>
</head>
<body>

<div class="orb orb1"></div>
<div class="orb orb2"></div>

<div class="container">

<h2>Welcome Back</h2>

<?php if(!empty($error)){ ?>
    <div class="error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

    <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" required>
    </div>

    <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required>
    </div>

    <button type="submit" name="signin">Sign In</button>

</form>

<div class="links">
    <a href="signup.php">Don't have an account? Sign Up</a>
</div>

</div>

</body>
</html>