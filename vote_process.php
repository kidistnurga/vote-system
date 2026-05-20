<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Invalid request");
}

$candidate = $_POST['candidate'] ?? '';

if ($candidate == '') {
    echo "<script>alert('❌ Please select a candidate'); window.location='vote.php';</script>";
    exit();
}

$user_id = $_SESSION['user']['id'];

// 🔴 check DB (NOT session only)
$check = $conn->prepare("SELECT has_voted FROM users WHERE id=?");
$check->bind_param("i", $user_id);
$check->execute();
$result = $check->get_result()->fetch_assoc();

if ($result['has_voted'] == 1) {
    die("❌ You already voted!");
}

// ✅ save vote
$stmt = $conn->prepare("UPDATE users SET vote=?, has_voted=1 WHERE id=?");
$stmt->bind_param("si", $candidate, $user_id);
$stmt->execute();

// update session
$_SESSION['user']['has_voted'] = 1;

// success
echo "<script>
alert('✅ Vote successful!');
window.location='vote.php';
</script>";
exit();
?>