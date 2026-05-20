<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Candidate</title>
</head>

<body>

<h2>Add Candidate</h2>

<form action="save_candidate.php" method="POST" enctype="multipart/form-data">

<input type="text" name="name" placeholder="Candidate Name" required><br><br>

<input type="text" name="party" placeholder="Party"><br><br>

<input type="text" name="position" placeholder="Position"><br><br>

<input type="file" name="image" required><br><br>

<button type="submit">Save Candidate</button>

</form>

<br>
<a href="admin_dashboard.php">Back</a>

</body>
</html>