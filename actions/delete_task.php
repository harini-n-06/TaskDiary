<?php

session_start();
include '../includes/db.php';

$id = $_GET['id'];

$sql = "DELETE FROM tasks
WHERE id='$id'";

mysqli_query($conn,$sql);

header("Location: ../index.php");
exit();

?>