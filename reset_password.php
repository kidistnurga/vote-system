<?php
include 'db.php';

$token = $_GET['token'] ?? '';

if (empty($token)) {
    die("Invalid link");
}

// SIMPLE CHECK (NO EXPIRY FIRST)
$stmt = $conn->prepare("SELECT id FROM users WHERE reset_token=?");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("❌ Link expired or invalid");
}
?>

<form action="update_password.php" method="POST">
<input type="hidden" name="token" value="<?php echo $token; ?>">
<input type="password" name="new_password" required>
<button type="submit">Reset Password</button>
</form>