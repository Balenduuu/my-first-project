<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About Us | Study Material Portal</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
    box-sizing:border-box;
    font-family:"Segoe UI", Arial, sans-serif;
}

body{
    margin:0;
    min-height:100vh;
    background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    color:#fff;
}

/* ===== TOP DARK HEADER ===== */
.topbar{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    background:#1e1e2f;
    padding:25px 0;
    text-align:center;
    font-size:22px;
    font-weight:600;
    color:#4fc3f7;
    z-index:1000;
}

/* Back button inside header */
.back-btn{
    position:absolute;
    left:25px;
    top:50%;
    transform:translateY(-50%);
    padding:7px 18px;
    border:none;
    border-radius:20px;
    background:#4fc3f7;
    color:#000;
    font-weight:600;
    cursor:pointer;
}

.back-btn:hover{
    background:#29b6f6;
}

/* ===== CONTENT AREA ===== */
.container{
    padding:150px 20px 60px 20px; /* push below header */
    display:flex;
    justify-content:center;
}

.about-wrapper{
    max-width:850px;
    width:100%;
}

.card{
    background:#1e1e2f;
    padding:35px;
    border-radius:18px;
    box-shadow:0 20px 40px rgba(0,0,0,0.6);
}

.card h2{
    color:#4fc3f7;
    margin-bottom:20px;
}

.card p{
    color:#ccc;
    line-height:1.7;
    margin-bottom:15px;
}

.card ul{
    margin-top:10px;
    padding-left:20px;
}

.card li{
    color:#ccc;
    margin-bottom:8px;
}
</style>
</head>

<body>


<div class="topbar">
    <button class="back-btn" onclick="goHome()">← Back</button>
    Study Material Portal
</div>


<div class="container">
    <div class="about-wrapper">
        <div class="card">
            <h2>About Us</h2>

            <p>
                The <strong>Study Material Portal</strong> is designed to help students
                easily share, access, and manage academic notes in a secure and
                organized way.
            </p>

            <p>
                This platform allows students to upload study materials, which are
                reviewed and approved by administrators before being made available
                to other users.
            </p>

            <p>
                Our goal is to create a collaborative learning environment where
                quality study resources are accessible to everyone.
            </p>

            <h3 style="color:#4fc3f7;margin-top:20px;">Key Features</h3>
            <ul>
                <li>Role-based access (Admin & User)</li>
                <li>Secure upload and approval system</li>
                <li>Organized notes by subject and semester</li>
                <li>Easy download of approved materials</li>
            </ul>
        </div>
    </div>
</div>

<script>
function goHome(){
    window.location.href="home.php";
}
</script>

</body>
</html>