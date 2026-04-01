<?php
session_start();

/* Remove session data */
$_SESSION = array();

/* Destroy session */
if(session_id() !== ""){
    session_destroy();
}

/* Remove session cookie */
setcookie(session_name(), '', time()-3600, '/');

header("Location: signin.php");
exit();
?>