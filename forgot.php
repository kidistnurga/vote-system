<?php
include 'db.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $identifier = trim($_POST['identifier']);

    if (empty($identifier)) {
        die("Input required");
    }

    // 🔍 search by email OR phone
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? OR phone=?");
    $stmt->bind_param("ss", $identifier, $identifier);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        die("❌ User not found");
    }

    $user = $result->fetch_assoc();

    $voter_code = $user['voter_code'];

    // 🔐 generate reset token
    $token = bin2hex(random_bytes(40));
    $expire = date("Y-m-d H:i:s", strtotime("+30 minutes"));

    $update = $conn->prepare("UPDATE users SET reset_token=?, token_expire=? WHERE id=?");
    $update->bind_param("ssi", $token, $expire, $user['id']);
    $update->execute();

    $reset_link = "http://localhost/vote-system/reset_password.php?token=$token";

    echo "<h2>✅ Account Found</h2>";

    // ✔ VOTER CODE OUTPUT
    echo "🆔 Your Voter Code: <b>$voter_code</b><br><br>";

    // ✔ PASSWORD RESET LINK
    echo "🔐 Reset Password:<br>";
    echo "<a href='$reset_link'>$reset_link</a>";
}
?>