<?php

session_start();

// Check if session exists
if(!isset($_SESSION["email"]))
{
    echo "Please Login First";
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

    <h2>User Dashboard</h2>

    <h3>User Data Stored in Session</h3>

    <p>
        <strong>Email:</strong>
        <?php echo $_SESSION["email"]; ?>
    </p>

    <p>
        <strong>Password:</strong>
        <?php echo $_SESSION["password"]; ?>
    </p>

    <p>
        <strong>Session ID:</strong>
        <?php echo session_id(); ?>
    </p>

    <a href="logout.php">Logout</a>

</body>
</html>