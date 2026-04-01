<?php
session_start();
require_once("config/connect.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] !== "admin"){
    header("Location: signin.php");
    exit();
}

$allNotes = mysqli_query($conn,"
SELECT notes.*, users.fullname 
FROM notes
JOIN users ON notes.user_id = users.id
ORDER BY notes.uploaded_at DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>All Uploads</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
body{
background:linear-gradient(120deg,#0f2027,#203a43,#2c5364);
color:#fff;
font-family:'Poppins',sans-serif;
padding:50px;
}
table{
width:100%;
border-collapse:collapse;
}
th,td{
padding:12px;
}
th{
color:#00c6ff;
}
a{
color:#00c6ff;
text-decoration:none;
}
.delete{
color:#ff4b2b;
}

/* Back Button Style */
.backbtn{
display:inline-block;
margin-bottom:20px;
padding:10px 18px;
background:#00c6ff;
color:#fff;
border-radius:6px;
font-weight:600;
transition:0.3s;
}
.backbtn:hover{
background:#0096c7;
}
</style>
</head>
<body>

<h2>All Uploaded Notes</h2>

<a href="admin.php" class="backbtn">⬅ Back to Dashboard</a>

<br><br>

<?php if(mysqli_num_rows($allNotes) > 0){ ?>

<table border="1">

<tr>
<th>Student</th>
<th>Department</th>
<th>Semester</th>
<th>Subject</th>
<th>Status</th>
<th>View</th>
<th>Delete</th>
</tr>

<?php while($row = mysqli_fetch_assoc($allNotes)){ ?>

<tr>

<td><?php echo $row['fullname']; ?></td>
<td><?php echo $row['department']; ?></td>
<td><?php echo $row['semester']; ?></td>
<td><?php echo $row['subject']; ?></td>
<td><?php echo $row['status']; ?></td>

<td>
<a href="view_note.php?id=<?php echo $row['id']; ?>" target="_blank">
View
</a>
</td>

<td>
<a class="delete"
href="delete.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this note?')">
Delete
</a>
</td>

</tr>

<?php } ?>

</table>

<?php } else { ?>
<p>No uploads available.</p>
<?php } ?>

</body>
</html>