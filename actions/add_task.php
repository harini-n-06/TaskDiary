<?php

session_start();
include '../includes/db.php';

$user_id = $_SESSION['user_id'];

$task_name = $_POST['task_name'];
$priority = $_POST['priority'];
$due_time = $_POST['due_time'];

$sql = "INSERT INTO tasks
(user_id, task_name, priority, due_time)
VALUES
('$user_id', '$task_name', '$priority', '$due_time')";
mysqli_query($conn,$sql);
header("Location: ../index.php?task=success");
exit();
?>