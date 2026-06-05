<?php

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

include 'includes/db.php';

$user_id = $_SESSION['user_id'];

$now = date("Y-m-d H:i:s");

$notify_sql = "SELECT * FROM tasks
WHERE user_id='$user_id'
AND status='Pending'
AND due_time <= '$now'";

$notify_result = mysqli_query($conn, $notify_sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>TaskDiary Dashboard</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/dashboard.css">
</head>

<body>
    <body id="pageBody">

<div class="container">

    <h1>📖 TaskDiary</h1>

    <?php
    if(mysqli_num_rows($notify_result) > 0)
    {
        echo "
        <div class='alert'>
            🔔 You have pending overdue tasks!
        </div>
        ";
    }
    ?>

    <h2 id="currentDate"></h2>
    <h3 id="currentTime"></h3>

    <h2>
        Welcome,
        <?php echo $_SESSION['user_name']; ?>
</h2>
<?php
if(isset($_GET['task']))
{
    echo "<div class='success'>✅ Task Added Successfully</div>";
}

if(isset($_GET['reflection']))
{
    echo "<div class='success'>📝 Reflection Saved Successfully</div>";
}
?>
    <hr>
    <div>

        <button id="themeToggle">
            🌙 Dark Mode
</button>

    </div>
    <select name="category" id="category">
    <option value="study">Study</option>
    <option value="work">Work</option>
    <option value="health">Health</option>
    <option value="personal">Personal</option>
</select>


    <?php

    $total_tasks_query = mysqli_query(
    $conn,
    "SELECT * FROM tasks WHERE user_id='$user_id'"
    );

    $total_tasks = mysqli_num_rows($total_tasks_query);

    $completed_tasks_query = mysqli_query(
    $conn,
    "SELECT * FROM tasks
    WHERE user_id='$user_id'
    AND status='Completed'"
    );

    $completed_tasks =
    mysqli_num_rows($completed_tasks_query);

    if($total_tasks > 0)
    {
        $productivity =
        round(($completed_tasks/$total_tasks)*100);
    }
    else
    {
        $productivity = 0;
    }

    ?>

    <hr>

    <h2>Add New Task</h2>

    <form action="actions/add_task.php" method="POST">

        <input
        type="text"
        name="task_name"
        placeholder="Task Name"
        required>

        <select name="priority">
            <option value="High">High</option>
            <option value="Medium">Medium</option>
            <option value="Low">Low</option>
        </select>

        <input
        type="datetime-local"
        name="due_time"
        required>

        <button type="submit">
            Add Task
        </button>

    </form>

    <hr>

    <h2>Pending Tasks</h2>

    <?php

    $sql = "SELECT * FROM tasks
    WHERE user_id='$user_id'
    AND status='Pending'
    ORDER BY due_time ASC";

    $result = mysqli_query($conn, $sql);

    while($task = mysqli_fetch_assoc($result))
    {
    ?>

    <div class="task-card">

        <h3><?php echo $task['task_name']; ?></h3>

        <p>
            Priority:
            <?php echo $task['priority']; ?>
        </p>

        <p>
            Deadline:
            <?php echo $task['due_time']; ?>
        </p>

        <a href="actions/complete_task.php?id=<?php echo $task['id']; ?>">
            Complete
        </a>

        <a href="actions/delete_task.php?id=<?php echo $task['id']; ?>">
            Delete
        </a>

    </div>

    <?php
    }
    ?>

    <hr><?php

$streak_query = mysqli_query(
$conn,
"SELECT streak FROM users
WHERE id='$user_id'"
);

$streak_data = mysqli_fetch_assoc($streak_query);

?>
<div class="score-box">

    <h2>
        🔥 Productivity Score:
        <?php echo $productivity; ?>%
    </h2>

    <?php

    $streak_query = mysqli_query(
        $conn,
        "SELECT streak FROM users
         WHERE id='$user_id'"
    );

    $streak_data = mysqli_fetch_assoc($streak_query);

    ?>

    <h3>
        🔥 Streak:
        <?php echo $streak_data['streak']; ?> Days
    </h3>

</div>

    <h2>Completed Tasks</h2>

    <?php

    $sql = "SELECT * FROM tasks
    WHERE user_id='$user_id'
    AND status='Completed'";

    $result = mysqli_query($conn, $sql);

    while($task = mysqli_fetch_assoc($result))
    {
    ?>

    <div class="task-card">

        <h3>
            ✓ <?php echo $task['task_name']; ?>
        </h3>

    </div>

    <?php
    }
    ?>

    <hr>

    <h2>📝 Daily Reflection</h2>

    <form action="actions/save_reflection.php" method="POST">

        <textarea
        name="reflection"
        rows="5"
        cols="50"
        placeholder="What did you achieve today?"
        required></textarea>

        <br><br>

        <button type="submit">
            Save Reflection
        </button>

    </form>

    <hr>

    <h2>📖 Previous Reflections</h2>

    <?php

    $reflection_sql = "SELECT * FROM reflections
    WHERE user_id='$user_id'
    ORDER BY created_at DESC";

    $reflection_result =
    mysqli_query($conn,$reflection_sql);

    if(mysqli_num_rows($reflection_result) > 0)
    {
        while($reflection =
        mysqli_fetch_assoc($reflection_result))
        {
    ?>

    <div class="task-card">

        <p>
            <?php echo $reflection['reflection']; ?>
        </p>

        <small>
            <?php echo $reflection['created_at']; ?>
        </small>

    </div>

    <?php
        }
    }
    else
    {
        echo "<p>No reflections yet.</p>";
    }
    ?>

    <hr>

    <h2>📬 Future Self Note</h2>

    <form action="actions/save_future_note.php" method="POST">

        <textarea
        name="message"
        rows="5"
        cols="50"
        placeholder="Write a message for your future self..."
        required></textarea>

        <br><br>

        <input
        type="date"
        name="open_date"
        required>

        <br><br>

        <button type="submit">
            Save Future Note
        </button>

    </form>

    <hr>

    <h2>🔓 Unlocked Future Notes</h2>

    <?php

    $today = date("Y-m-d");

    $future_sql = "SELECT * FROM future_notes
    WHERE user_id='$user_id'
    AND open_date <= '$today'
    ORDER BY open_date DESC";

    $future_result =
    mysqli_query($conn,$future_sql);

    if(mysqli_num_rows($future_result) > 0)
    {
        while($note =
        mysqli_fetch_assoc($future_result))
        {
    ?>

    <div class="task-card">

        <p>
            <?php echo $note['message']; ?>
        </p>

        <small>
            Opened:
            <?php echo $note['open_date']; ?>
        </small>

    </div>

    <?php
        }
    }
    else
    {
        echo "<p>No unlocked notes yet.</p>";
    }
    ?>

</div>

<script src="js/clock.js"></script>
<a href="logout.php">Logout</a>
<script src="js/theme.js"></script>
<script src="js/category-theme.js"></script>
</body>
</html>