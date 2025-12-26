<?php
include "../config/database.php";

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$conn->query("INSERT INTO contacts (name,email,message)
              VALUES ('$name','$email','$message')");

echo "success";
