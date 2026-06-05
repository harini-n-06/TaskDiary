<?php

session_start();
include 'includes/db.php';

$message = "";

if(isset($_POST['login']))
{
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0)
    {
        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password']))
        {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            header("Location: index.php");
            exit();
        }
        else
        {
            $message = "Invalid Password";
        }
    }
    else
    {
        $message = "Email Not Found";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/login.css">
</head>
<body>

<div class="container">

    <h1>📖 TaskDiary</h1>

    <p class="tagline">
        Track Tasks • Reflect Daily • Grow Better
    </p>

    <h2>Welcome Back</h2>

    <?php
    if($message != "")
    {
        echo "<p class='error'>$message</p>";
    }
    ?>

    <form method="POST">

        <input
        type="email"
        name="email"
        placeholder="Enter Email"
        required>

        <input
        type="password"
        name="password"
        placeholder="Enter Password"
        required>

        <button
        type="submit"
        name="login">
            Login
        </button>

    </form>

    <br>
<a href="register.php" class="register-btn">
    Create New Account
</a>

</div>

</body>
</html>