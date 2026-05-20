<?php
include 'db.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'] ?? '';

    if (empty($email)) {
        die("Email is required");
    }

    $stmt = $conn->prepare("SELECT voter_code FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        die("❌ Email not found");
    }

    $user = $result->fetch_assoc();
    $voter_code = $user['voter_code'];

    echo "✅ Your Voter Code is: <b>$voter_code</b>";
}
?>