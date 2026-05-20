<?php
include 'db.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $token = $_POST['token'] ?? '';
    $new_password = $_POST['new_password'] ?? '';

    if (empty($token) || empty($new_password)) {
        die("Missing data");
    }

    // check token FIRST
    $stmt = $conn->prepare("SELECT id FROM users WHERE reset_token=?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        die("❌ Token not found (invalid link)");
    }

    // hash password
    $hashed = password_hash($new_password, PASSWORD_DEFAULT);

    // update password + clear token
    $update = $conn->prepare("
        UPDATE users 
        SET password=?, reset_token=NULL, token_expire=NULL 
        WHERE reset_token=?
    ");

    $update->bind_param("ss", $hashed, $token);

    if ($update->execute()) {
        echo "✅ Password updated successfully. <a href='login.html'>Login</a>";
    } else {
        echo "❌ Update failed: " . $conn->error;
    }
}
?>