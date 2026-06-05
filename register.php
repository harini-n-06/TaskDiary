<?php

include 'includes/db.php';

$message = "";

if(isset($_POST['register']))
{
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password != $confirm_password)
    {
        $message = "Passwords do not match!";
    }
    else
    {
        $check = mysqli_query(
            $conn,
            "SELECT * FROM users WHERE email='$email'"
        );

        if(mysqli_num_rows($check) > 0)
        {
            $message = "Email already exists!";
        }
        else
        {
            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $sql = "INSERT INTO users
            (name,email,password)
            VALUES
            ('$name','$email','$hashed_password')";

            if(mysqli_query($conn,$sql))
            {
                header("Location: login.php");
                exit();
            }
            else
            {
                $message = "Something went wrong!";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/login.css">
</head>
<body>

<div class="container">

    <h1>📖 TaskDiary</h1>

    <p class="tagline">
        Create Your Account
    </p>

    <h2>Register</h2>

    <?php
    if($message != "")
    {
        echo "<p class='error'>$message</p>";
    }
    ?>

    <form method="POST">

        <input
        type="text"
        name="name"
        placeholder="Enter Name"
        required>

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

        <input
        type="password"
        name="confirm_password"
        placeholder="Confirm Password"
        required>

        <button
        type="submit"
        name="register">
            Register
        </button>

    </form>

    <a href="login.php">
        Already have an account? Login
    </a>

</div>

</body>
</html>