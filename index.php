
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Study Material Portal</title>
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


.navbar{
    display:flex;
    justify-content:center;
    align-items:center;
    padding:18px 40px;
    background:#1e1e2f;
    box-shadow:0 5px 15px rgba(0,0,0,0.6);
}

.navbar h1{
    color:#4fc3f7;
    font-size:26px;
}


.hero{
    display:flex;
    justify-content:center;
    align-items:center;
    padding:100px 20px;
}

.hero-card{
    max-width:820px;
    background:#1e1e2f;
    padding:55px;
    border-radius:22px;
    text-align:center;
    box-shadow:0 25px 50px rgba(0,0,0,0.7);
}

.hero-card h2{
    font-size:38px;
    color:#4fc3f7;
    margin-bottom:18px;
}

.hero-card p{
    font-size:18px;
    color:#ccc;
    margin-bottom:40px;
    line-height:1.6;
}


.actions{
    display:flex;
    justify-content:center;
    margin-bottom:45px;
}

.actions button{
    padding:14px 36px;
    border:none;
    border-radius:30px;
    background:#4fc3f7;
    color:#000;
    font-size:17px;
    font-weight:600;
    cursor:pointer;
}

.actions button:hover{
    background:#29b6f6;
}


.features{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:25px;
}

.feature-box{
    background:#2a2a40;
    padding:25px;
    border-radius:16px;
    box-shadow:0 15px 30px rgba(0,0,0,0.6);
}

.feature-box h3{
    color:#4fc3f7;
    margin-bottom:10px;
}

.feature-box p{
    color:#ccc;
    font-size:14px;
}


footer{
    text-align:center;
    padding:20px;
    
    color:#aaa;
    font-size:14px;
}
</style>
</head>

<body>


<div class="navbar">
    <h1>Study Material Portal</h1>
</div>


<div class="hero">
    <div class="hero-card">
        <h2>Share • Learn • Succeed</h2>
        <p>
            A centralized platform for students to access
            semester-wise study materials verified by administrators.
        </p>

        <div class="actions">
            <button onclick="goSignin()">Get Started</button>
        </div>

        
        <div class="features">
            <div class="feature-box">
                <h3>Admin Verified</h3>
                <p>Notes are approved by administrators for quality.</p>
            </div>
            <div class="feature-box">
                <h3>Semester Wise</h3>
                <p>Find subjects easily from Semester 1 to 6.</p>
            </div>
            <div class="feature-box">
                <h3>Secure Access</h3>
                <p>Only registered users can download materials.</p>
            </div>
        </div>
    </div>
</div>

<footer>
    © 2026 Study Material Portal | Academic Mini Project
</footer>

<script>
function goSignin(){
    window.location.href = "signin.php";
}
</script>

</body>
</html>
