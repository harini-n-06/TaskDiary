<?php

session_start();
include '../includes/db.php';

if(!isset($_SESSION['user_id']))
{
    die("User not logged in");
}

$user_id = $_SESSION['user_id'];

$reflection = $_POST['reflection'] ?? '';

if(empty($reflection))
{
    die("Reflection cannot be empty");
}

$sql = "INSERT INTO reflections (user_id, reflection)
VALUES ('$user_id', '$reflection')";
mysqli_query($conn,$sql);
header("Location: ../index.php?reflection=success");
exit();

?>