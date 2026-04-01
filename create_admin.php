<?php
require_once("config/connect.php");

$password = password_hash("admin123", PASSWORD_DEFAULT);

$sql = "INSERT INTO users (fullname, username, department, password, role)
VALUES ('Administrator','admin2','Administration','$password','admin')";

if(mysqli_query($conn,$sql)){
    echo "Admin created successfully!";
}else{
    echo "Error creating admin";
}
?>