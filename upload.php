<?php
session_start();
require_once("config/connect.php");

if (!isset($_SESSION['userid'])) {
    header("Location: signin.php");
    exit();
}

$message = "";

/* User department from session */
$user_department = $_SESSION['department'];

if (isset($_POST['upload'])) {

    $user_id    = $_SESSION['userid'];
    $department = $_SESSION['department'];
    $semester   = trim($_POST['semester']);
    $subject    = trim($_POST['subject']);

    if (empty($semester) || empty($subject)) {
        $message = "<div class='error'>All fields are required!</div>";
    } 
    else {

        if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {

            $maxSize = 10 * 1024 * 1024;

            $fileName = $_FILES['file']['name'];
            $fileTmp  = $_FILES['file']['tmp_name'];
            $fileSize = $_FILES['file']['size'];
            $fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            if ($fileExt !== "pdf") {

                $message = "<div class='error'>Only PDF files are allowed!</div>";

            } 
            elseif ($fileSize > $maxSize) {

                $message = "<div class='error'>File too large! Maximum 10MB allowed.</div>";

            } 
            else {

                if (!is_dir("uploads")) {
                    mkdir("uploads",0777,true);
                }

                $newFileName = time()."_".uniqid().".pdf";
                $uploadPath = "uploads/".$newFileName;

                if (move_uploaded_file($fileTmp,$uploadPath)) {

                    $stmt = mysqli_prepare($conn,
                        "INSERT INTO notes (user_id,department,semester,subject,file,status)
                         VALUES (?,?,?,?,?,'pending')"
                    );

                    mysqli_stmt_bind_param($stmt,"issss",
                        $user_id,
                        $department,
                        $semester,
                        $subject,
                        $newFileName
                    );

                    if (mysqli_stmt_execute($stmt)) {
                        $message = "<div class='success'>✔ Notes Uploaded Successfully! Waiting for Admin Approval.</div>";
                    } else {
                        $message = "<div class='error'>Database Error!</div>";
                    }

                    mysqli_stmt_close($stmt);

                } 
                else {
                    $message = "<div class='error'>File Upload Failed!</div>";
                }
            }

        } 
        else {
            $message = "<div class='error'>Please select a file!</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Upload Notes | Study Portal</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;600;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}

body{
    min-height:100vh;
    background:linear-gradient(120deg,#0f2027,#203a43,#2c5364);
    display:flex;
    justify-content:center;
    align-items:center;
}

.container{
    width:100%;
    max-width:600px;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(25px);
    border-radius:25px;
    padding:45px;
    box-shadow:0 25px 60px rgba(0,0,0,0.5);
}

h2{
    text-align:center;
    color:#fff;
    margin-bottom:25px;
}

.form-group{
    margin-bottom:18px;
}

label{
    color:#ddd;
    font-size:13px;
    margin-bottom:6px;
    display:block;
}

input, select{
    width:100%;
    padding:12px;
    border-radius:10px;
    border:1px solid rgba(255,255,255,0.3);
    background:rgba(255,255,255,0.1);
    color:#fff;
}

input:focus, select:focus{
    outline:none;
    border-color:#00c6ff;
}

.file-box{
    border:2px dashed rgba(255,255,255,0.4);
    padding:25px;
    border-radius:12px;
    text-align:center;
    color:#ccc;
    cursor:pointer;
}

.file-box input{
    display:none;
}

button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:30px;
    background:linear-gradient(90deg,#00c6ff,#0072ff);
    color:#fff;
    font-weight:600;
    cursor:pointer;
    margin-top:10px;
}

.success{
    background:#00c853;
    padding:12px;
    border-radius:10px;
    text-align:center;
    margin-bottom:15px;
    color:#fff;
}

.error{
    background:#d50000;
    padding:12px;
    border-radius:10px;
    text-align:center;
    margin-bottom:15px;
    color:#fff;
}

.back{
    text-align:center;
    margin-top:20px;
}

.back a{
    color:#00c6ff;
    text-decoration:none;
}
</style>
</head>
<body>

<div class="container">
    <h2>Upload Study Notes</h2>

    <?php echo $message; ?>

    <form method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label>Department</label>
            <input type="text" value="<?php echo htmlspecialchars($user_department); ?>" readonly>
        </div>

        <div class="form-group">
            <label>Semester</label>
            <input type="text" name="semester" required>
        </div>

        <div class="form-group">
            <label>Subject</label>
            <input type="text" name="subject" required>
        </div>

        <div class="form-group">
            <label>Upload PDF File</label>
            <label class="file-box">
                Click to Select PDF
                <input type="file" name="file" id="fileInput" accept="application/pdf" required>
                <div id="file-name"></div>
            </label>
        </div>

        <button type="submit" name="upload">Upload Notes</button>
    </form>

    <div class="back">
        <a href="home.php">← Back to Home</a>
    </div>
</div>

<script>
const fileInput = document.getElementById("fileInput");
const fileNameDisplay = document.getElementById("file-name");

fileInput.addEventListener("change", function(){
    if(this.files.length > 0){
        fileNameDisplay.textContent = "Selected: " + this.files[0].name;
    }
});
</script>

</body>
</html>