<?php
session_start();
include "../config/database.php";

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = $conn->prepare("
    SELECT * FROM admins 
    WHERE username=? AND password=?
");
$query->bind_param("ss", $username, $password);
$query->execute();

$result = $query->get_result();

if($result->num_rows > 0){
    $_SESSION['admin'] = true;
    echo "success";
}else{
    echo "error";
}
