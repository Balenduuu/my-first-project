<?php
session_start();
require_once("config/connect.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] !== "admin"){
    header("Location: signin.php");
    exit();
}

if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    $result = mysqli_query($conn,"SELECT file FROM notes WHERE id=$id");
    $row = mysqli_fetch_assoc($result);

    if($row){

        $filePath = "uploads/" . $row['file'];

        if(file_exists($filePath)){
            unlink($filePath);
        }

        mysqli_query($conn,"DELETE FROM notes WHERE id=$id");
    }
}

header("Location: all_uploads.php");
exit();
?>