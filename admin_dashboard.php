<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
</head>

<body>

<h2>Admin Dashboard</h2>

<a href="view_voters.php">View Voters</a><br><br>
<a href="view_votes.php">View Votes</a><br><br>
<a href="view_candidates.php">View Candidates</a><br><br>
<a href="add_candidate.php">➕ Add Candidate</a><br><br>
<a href="logout.php">Logout</a>

</body>
</html>