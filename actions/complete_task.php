<?php

session_start();

include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$id = $_GET['id'];

$sql = "UPDATE tasks
        SET status='Completed'
        WHERE id='$id'";

mysqli_query($conn, $sql);

$today = date("Y-m-d");

$total_today = mysqli_query(
    $conn,
    "SELECT * FROM tasks
     WHERE user_id='$user_id'
     AND DATE(due_time)='$today'"
);

$completed_today = mysqli_query(
    $conn,
    "SELECT * FROM tasks
     WHERE user_id='$user_id'
     AND DATE(due_time)='$today'
     AND status='Completed'"
);

if (
    mysqli_num_rows($total_today) ==
    mysqli_num_rows($completed_today)
    &&
    mysqli_num_rows($total_today) > 0
) {
    mysqli_query(
        $conn,
        "UPDATE users
         SET streak = streak + 1
         WHERE id='$user_id'"
    );
}

header("Location: ../index.php");
exit();

?>