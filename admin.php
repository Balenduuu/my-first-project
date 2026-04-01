<?php
session_start();
require_once("config/connect.php");

/* CHECK LOGIN */
if(!isset($_SESSION['userid'])){
    header("Location: signin.php");
    exit();
}

/* CHECK ADMIN ROLE */
if($_SESSION['role'] != "admin"){
    header("Location: home.php");
    exit();
}

/* DELETE NOTE */
if(isset($_GET['delete_id'])){
    $id = intval($_GET['delete_id']);
    $result = mysqli_query($conn, "SELECT file FROM notes WHERE id=$id");
    $row = mysqli_fetch_assoc($result);

    if($row){
        $filePath = "uploads/" . $row['file'];
        if(file_exists($filePath)){
            unlink($filePath);
        }
        mysqli_query($conn, "DELETE FROM notes WHERE id=$id");
    }

    header("Location: admin.php");
    exit();
}

/* APPROVE NOTE */
if(isset($_GET['approve_id'])){
    $id = intval($_GET['approve_id']);
    mysqli_query($conn, "UPDATE notes SET status='approved' WHERE id=$id");
    header("Location: admin.php");
    exit();
}

/* TOTAL USERS */
$userQuery = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
$userData = mysqli_fetch_assoc($userQuery);
$totalUsers = $userData['total'];

/* TOTAL NOTES */
$noteQuery = mysqli_query($conn, "SELECT COUNT(*) as total FROM notes");
$noteData = mysqli_fetch_assoc($noteQuery);
$totalNotes = $noteData['total'];

/* PENDING NOTES */
$pendingQuery = mysqli_query($conn,
    "SELECT COUNT(*) as total FROM notes WHERE status='pending'");
$pendingData = mysqli_fetch_assoc($pendingQuery);
$pendingNotes = $pendingData['total'];

/* PENDING NOTE LIST */
$notesQuery = mysqli_query($conn,
    "SELECT notes.*, users.fullname
     FROM notes
     JOIN users ON notes.user_id = users.id
     WHERE notes.status='pending'
     ORDER BY notes.id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | Study Portal</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{min-height:100vh;background:linear-gradient(120deg,#0f2027,#203a43,#2c5364);color:#fff;overflow-x:hidden;position:relative;}
.orb{position:absolute;border-radius:50%;filter:blur(90px);opacity:0.6;animation:float 8s infinite alternate ease-in-out;}
.orb1{width:450px;height:450px;background:#00c6ff;top:-180px;left:-150px;}
.orb2{width:350px;height:350px;background:#ff00cc;bottom:-150px;right:-150px;animation-duration:10s;}
@keyframes float{from{transform:translateY(0);}to{transform:translateY(40px);}}
.header{display:flex;justify-content:space-between;align-items:center;padding:25px 50px;backdrop-filter:blur(15px);background:rgba(255,255,255,0.05);border-bottom:1px solid rgba(255,255,255,0.1);}
.header h1{font-weight:600;letter-spacing:1px;}
.header-buttons{display:flex;gap:15px;}
.logout{background:linear-gradient(90deg,#ff416c,#ff4b2b);padding:10px 20px;border-radius:30px;text-decoration:none;color:#fff;font-weight:600;}
.all-uploads{background:linear-gradient(90deg,#0072ff,#00c6ff);}
.container{padding:50px;position:relative;z-index:2;}
.cards{display:flex;gap:25px;flex-wrap:wrap;margin-bottom:50px;}
.card{flex:1;min-width:220px;background:rgba(255,255,255,0.08);backdrop-filter:blur(20px);padding:30px;border-radius:20px;box-shadow:0 20px 40px rgba(0,0,0,0.4);}
.card h3{font-size:14px;color:#ccc;margin-bottom:10px;}
.card p{font-size:34px;font-weight:700;background:linear-gradient(90deg,#00c6ff,#0072ff);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.table-container{background:rgba(255,255,255,0.08);backdrop-filter:blur(20px);padding:30px;border-radius:20px;box-shadow:0 20px 40px rgba(0,0,0,0.4);}
.table-container h2{margin-bottom:20px;}
table{width:100%;border-collapse:collapse;}
th, td{padding:14px;text-align:left;}
th{color:#00c6ff;border-bottom:1px solid rgba(255,255,255,0.2);}
td{border-bottom:1px solid rgba(255,255,255,0.05);}
.action-btn{padding:7px 14px;border-radius:20px;text-decoration:none;font-size:13px;font-weight:600;}
.approve{background:linear-gradient(90deg,#00c853,#009624);color:#fff;}
.delete{background:linear-gradient(90deg,#ff416c,#ff4b2b);color:#fff;}
.no-data{text-align:center;padding:30px;color:#ccc;}
</style>

<script>
function confirmLogout(){
    return confirm("Are you sure you want to logout?");
}
</script>

</head>

<body>

<div class="orb orb1"></div>
<div class="orb orb2"></div>

<div class="header">
    <h1>Admin Dashboard</h1>
    <div class="header-buttons">
        <a href="all_uploads.php" class="logout all-uploads">All Uploads</a>
        <a href="logout.php" class="logout" onclick="return confirmLogout()">Logout</a>
    </div>
</div>

<div class="container">

<div class="cards">
    <div class="card">
        <h3>Total Users</h3>
        <p><?php echo $totalUsers; ?></p>
    </div>
    <div class="card">
        <h3>Total Notes</h3>
        <p><?php echo $totalNotes; ?></p>
    </div>
    <div class="card">
        <h3>Pending Approvals</h3>
        <p><?php echo $pendingNotes; ?></p>
    </div>
</div>

<div class="table-container">
<h2>Pending Notes</h2>

<?php if(mysqli_num_rows($notesQuery) > 0){ ?>

<table>
<tr>
<th>Student</th>
<th>Department</th>
<th>Semester</th>
<th>Subject</th>
<th>File</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($notesQuery)){ ?>
<tr>

<td><?php echo $row['fullname']; ?></td>
<td><?php echo $row['department']; ?></td>
<td><?php echo $row['semester']; ?></td>
<td><?php echo $row['subject']; ?></td>

<td>
<a href="view_note.php?id=<?php echo $row['id']; ?>" target="_blank" style="color:#00c6ff;">
View PDF
</a>
</td>

<td>
<a class="action-btn approve" href="admin.php?approve_id=<?php echo $row['id']; ?>">Approve</a>
<a class="action-btn delete" href="admin.php?delete_id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this note?')">Delete</a>
</td>

</tr>
<?php } ?>

</table>

<?php } else { ?>
<div class="no-data">No pending notes available.</div>
<?php } ?>

</div>
</div>
</body>
</html>