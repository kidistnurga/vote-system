<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
?>

<h2>Welcome <?php echo $user['first_name']; ?></h2>

<a href="vote.php">Vote Now</a><br>
<a href="result.php">View Results</a><br>
<a href="logout.php">Logout</a>