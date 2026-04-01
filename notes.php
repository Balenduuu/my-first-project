<?php
session_start();
require_once("config/connect.php");

if(!isset($_SESSION['userid'])){
    header("Location: signin.php");
    exit();
}

$user_id = $_SESSION['userid'];

$search = "";
$semester = "";

if(isset($_GET['search'])){
    $search = mysqli_real_escape_string($conn,$_GET['search']);
}

if(isset($_GET['semester'])){
    $semester = mysqli_real_escape_string($conn,$_GET['semester']);
}

/* GET NOTES FROM SAME DEPARTMENT */

$query = "SELECT notes.*
FROM notes
JOIN users ON notes.user_id = users.id
WHERE users.department = (
    SELECT department FROM users WHERE id='$user_id'
)
AND notes.status='approved'";

if($search != ""){
    $query .= " AND notes.subject LIKE '%$search%'";
}

if($semester != ""){
    $query .= " AND notes.semester='$semester'";
}

$query .= " ORDER BY notes.id DESC";

$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Notes | Study Portal</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}

body{
background:linear-gradient(135deg,#0f172a,#1e293b);
color:white;
min-height:100vh;
overflow-x:hidden;
}

body::before{
content:"";
position:fixed;
width:500px;
height:500px;
background:radial-gradient(circle,#38bdf8 0%,transparent 70%);
top:-100px;
right:-100px;
opacity:0.15;
z-index:0;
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

.navbar h2{font-weight:600;}

.navbar a{
color:#cbd5e1;
text-decoration:none;
margin-left:20px;
transition:0.3s;
}

.navbar a:hover{color:#38bdf8;}

.main{
position:relative;
z-index:1;
padding-top:130px;
width:90%;
max-width:1200px;
margin:auto;
}

.page-header{
text-align:center;
margin-bottom:40px;
animation:fadeIn 1s ease;
}

.page-header span{color:#38bdf8;}

.filter-bar{
background:rgba(255,255,255,0.05);
padding:20px;
border-radius:15px;
backdrop-filter:blur(12px);
margin-bottom:40px;
display:flex;
gap:15px;
flex-wrap:wrap;
}

.filter-bar input,
.filter-bar select{
padding:10px;
border-radius:8px;
border:none;
outline:none;
}

.filter-bar button{
padding:10px 18px;
border-radius:8px;
border:none;
background:#38bdf8;
color:#0f172a;
font-weight:600;
cursor:pointer;
transition:0.3s;
}

.filter-bar button:hover{
background:#0ea5e9;
transform:scale(1.05);
}

.notes-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:30px;
}

.note-card{
background:rgba(255,255,255,0.05);
padding:30px;
border-radius:15px;
backdrop-filter:blur(12px);
transition:0.4s;
opacity:0;
transform:translateY(40px);
}

.note-card.show{
opacity:1;
transform:translateY(0);
}

.note-card:hover{
transform:translateY(-12px);
box-shadow:0 20px 40px rgba(0,0,0,0.4);
}

.btn{
display:inline-block;
padding:10px 18px;
border-radius:8px;
text-decoration:none;
margin-top:20px;
background:#38bdf8;
color:#0f172a;
font-weight:600;
transition:0.3s;
}

.btn:hover{
background:#0ea5e9;
transform:scale(1.05);
}

@keyframes fadeIn{
from{opacity:0;}
to{opacity:1;}
}

.empty{
text-align:center;
margin-top:50px;
opacity:0.7;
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

<div class="page-header">
<h1>Explore <span>Study Notes</span></h1>
<p>Find notes instantly using filters</p>
</div>

<form method="GET" class="filter-bar">
<input type="text" name="search" placeholder="Search subject..." value="<?php echo $search; ?>">

<select name="semester">
<option value="">All Semesters</option>
<option value="1" <?php if($semester=="1") echo "selected"; ?>>Semester 1</option>
<option value="2" <?php if($semester=="2") echo "selected"; ?>>Semester 2</option>
<option value="3" <?php if($semester=="3") echo "selected"; ?>>Semester 3</option>
<option value="4" <?php if($semester=="4") echo "selected"; ?>>Semester 4</option>
</select>

<button type="submit">Filter</button>
</form>

<?php if(mysqli_num_rows($result)>0){ ?>

<div class="notes-grid">

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<div class="note-card">

<h3><?php echo $row['subject']; ?></h3>

<p style="margin-top:10px;opacity:0.8;">
Semester: <?php echo $row['semester']; ?>
</p>

<a href="view_note.php?id=<?php echo $row['id']; ?>" class="btn">View</a>

<a href="uploads/<?php echo $row['file']; ?>" class="btn" download>Download</a>

</div>

<?php } ?>

</div>

<?php } else { ?>

<div class="empty">
<h3>No notes found</h3>
</div>

<?php } ?>

</div>

<script>
const cards = document.querySelectorAll(".note-card");
cards.forEach((card,index)=>{
setTimeout(()=>{
card.classList.add("show");
},index*120);
});
</script>

</body>
</html>