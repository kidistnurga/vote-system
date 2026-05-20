<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Support</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h2>🆘 Support / Help Center</h2>

    <h3>📌 How to use the system</h3>
    <ul>
        <li>Login using your voter code</li>
        <li>Go to Dashboard</li>
        <li>Click "Start Voting"</li>
        <li>Select only ONE candidate</li>
        <li>Submit your vote</li>
    </ul>

    <h3>⚠️ Common problems</h3>
    <ul>
        <li>Invalid login → check voter code & name</li>
        <li>Cannot vote → already voted or not logged in</li>
        <li>Page not working → refresh browser</li>
    </ul>

    <h3>📩 Contact Admin</h3>
    <p>Email: admin@voting.com</p>
    <p>Phone: +251-000-000</p>

    <button onclick="location.href='dashboard.php'">Back to Dashboard</button>

</div>

</body>
</html>