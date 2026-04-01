<?php
session_start();


if(!isset($_SESSION['userid'])){
    header("Location: signin.php");
    exit();
}

$username   = $_SESSION['fullname'] ?? "User";
$role       = $_SESSION['role'] ?? "";
$department = $_SESSION['department'] ?? "";
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard | Study Portal</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:linear-gradient(135deg,#0f172a,#1e293b);
    color:white;
    min-height:100vh;
    overflow-x:hidden;
}


.navbar{
    position:fixed;
    width:100%;
    top:0;
    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(10px);
    padding:15px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    z-index:1000;
}

.navbar h2{
    font-weight:600;
    letter-spacing:1px;
}

.navbar a{
    color:#cbd5e1;
    text-decoration:none;
    margin-left:20px;
    transition:0.3s;
}

.navbar a:hover{
    color:#38bdf8;
}


.main{
    padding-top:120px;
    width:90%;
    max-width:1200px;
    margin:auto;
}


.hero{
    text-align:center;
    margin-bottom:60px;
    animation:fadeIn 1.2s ease-in-out;
}

.hero h1{
    font-size:42px;
    margin-bottom:15px;
}

.hero span{
    color:#38bdf8;
}


.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}


.card{
    background:rgba(255,255,255,0.05);
    padding:30px;
    border-radius:15px;
    backdrop-filter:blur(10px);
    transition:0.4s;
    animation:slideUp 0.8s ease forwards;
}

.card:hover{
    transform:translateY(-10px);
    box-shadow:0 15px 30px rgba(0,0,0,0.4);
}

.card h3{
    margin-bottom:15px;
}

.btn{
    display:inline-block;
    padding:10px 18px;
    border-radius:8px;
    text-decoration:none;
    margin-top:15px;
    background:#38bdf8;
    color:#0f172a;
    font-weight:600;
    transition:0.3s;
}

.btn:hover{
    background:#0ea5e9;
}


@keyframes fadeIn{
    from{opacity:0;}
    to{opacity:1;}
}

@keyframes slideUp{
    from{opacity:0; transform:translateY(30px);}
    to{opacity:1; transform:translateY(0);}
}


.footer{
    margin-top:80px;
    text-align:center;
    padding:20px;
    color:#94a3b8;
}
</style>
</head>

<body>

<div class="navbar">
    <h2>Study Portal</h2>
    <div>
        <a href="home.php">Dashboard</a>
        <a href="notes.php">Notes</a>
        <a href="upload.php">Upload</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="main">

    <div class="hero">
        <h1>Welcome back, <span><?php echo htmlspecialchars($username); ?></span></h1>
        <p>
            Role: <?php echo htmlspecialchars($role); ?> | 
            Department: <?php echo htmlspecialchars($department); ?>
        </p>
        <p>Access and manage academic resources professionally.</p>
    </div>

    <div class="grid">

        <div class="card">
            <h3>📚 Browse Notes</h3>
            <p>View and download available study materials.</p>
            <a href="notes.php" class="btn">Explore</a>
        </div>

        <div class="card">
            <h3>⬆ Upload Notes</h3>
            <p>Share your academic materials with others.</p>
            <a href="upload.php" class="btn">Upload</a>
        </div>

        <div class="card">
            <h3>👤 Profile</h3>
            <p>Manage your account and profile settings.</p>
            <a href="profile.php" class="btn">Manage</a>
        </div>

    </div>

    <div class="footer">
        © <?php echo date("Y"); ?> Study Material Portal
    </div>

</div>

</body>
</html>