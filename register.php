<?php
include 'db.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $voter_code = "VOTER" . rand(10000, 99999);

    $first_name = $_POST['first_name'] ?? '';
    $middle_name = $_POST['middle_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $age = $_POST['age'] ?? '';
    $sex = $_POST['sex'] ?? '';
    $nationality = $_POST['nationality'] ?? '';
    $fan_id = $_POST['fan_id'] ?? '';
    $country = $_POST['country'] ?? '';
    $city = $_POST['city'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($phone) || empty($email) || empty($password)) {
        die("❌ Phone, Email, and Password are required");
    }

    // 🔴 STEP 1: CHECK IF USER ALREADY EXISTS
    $check = $conn->prepare("SELECT id FROM users WHERE phone=? OR email=?");
    $check->bind_param("ss", $phone, $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        die("❌ You are already registered. Please login.");
    }

    // 🔐 hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 🔴 STEP 2: INSERT USER
    $stmt = $conn->prepare("
        INSERT INTO users 
        (voter_code, first_name, middle_name, last_name, phone, age, sex, nationality, fan_id, country, city, email, password)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    $stmt->bind_param(
        "sssssssssssss",
        $voter_code,
        $first_name,
        $middle_name,
        $last_name,
        $phone,
        $age,
        $sex,
        $nationality,
        $fan_id,
        $country,
        $city,
        $email,
        $hashed_password
    );

    if ($stmt->execute()) {
        echo "✅ Registered successfully!<br>";
        echo "🆔 Your Voter Code: <b>$voter_code</b><br>";
        echo "👉 Now you can only login<br>";

        header("refresh:5;url=login.html");
        exit();
    } else {
        echo "❌ Error: " . $stmt->error;
    }
}
?>