<?php

session_start();
include '../includes/db.php';

$user_id = $_SESSION['user_id'];

$message = $_POST['message'];
$open_date = $_POST['open_date'];

$sql = "INSERT INTO future_notes
(user_id, message, open_date)
VALUES
('$user_id', '$message', '$open_date')";

if(mysqli_query($conn,$sql))
{
    header("Location: ../index.php");
    exit();
}
else
{
    echo mysqli_error($conn);
}

?>