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
    die("Access denied");
}

/* CHECK ID */
if(isset($_GET['id'])){
    $id = intval($_GET['id']);

    /* APPROVE NOTE */
    $stmt = $conn->prepare("UPDATE notes SET status='approved' WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
}

/* REDIRECT BACK */
header("Location: admin.php");
exit();
?>