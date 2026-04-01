<?php
session_start();
require_once("config/connect.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] !== "admin"){
    header("Location: signin.php");
    exit();
}

if(isset($_GET['id']) && !empty($_GET['id'])){

    $id = intval($_GET['id']);


    $stmt = mysqli_prepare($conn, "SELECT file FROM notes WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    if($row){

       
        $filePath = "uploads/" . $row['file'];
        if(file_exists($filePath)){
            unlink($filePath);
        }

        
        $deleteStmt = mysqli_prepare($conn, "DELETE FROM notes WHERE id = ?");
        mysqli_stmt_bind_param($deleteStmt, "i", $id);
        mysqli_stmt_execute($deleteStmt);
        mysqli_stmt_close($deleteStmt);
    }

    mysqli_stmt_close($stmt);
}


header("Location: admin.php");
exit();
?>