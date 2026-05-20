<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Invalid request");
}

$voter_code = $_POST['voter_code'] ?? '';
$password   = $_POST['password'] ?? '';

if (empty($voter_code) || empty($password)) {
    die("All fields are required");
}

// check user
$stmt = $conn->prepare("SELECT * FROM users WHERE voter_code = ?");
$stmt->bind_param("s", $voter_code);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Invalid voter code");
}

$user = $result->fetch_assoc();

// verify password
if (!password_verify($password, $user['password'])) {
    die("Invalid password");
}

// ✅ login success
$_SESSION['user'] = $user;

// ✅ redirect to vote page (FIXED)
header("Location: vote.php");
exit();
?>