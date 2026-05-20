<?php
include 'db.php';

$name = $_POST['name'];
$party = $_POST['party'];
$position = $_POST['position'];

// image upload
$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

$folder = "uploads/" . $image;
move_uploaded_file($tmp, $folder);

$sql = "INSERT INTO candidates (name, party, position, image)
        VALUES ('$name', '$party', '$position', '$folder')";

if ($conn->query($sql)) {
    echo "Candidate added successfully";
    echo "<br><a href='admin_dashboard.php'>Back</a>";
} else {
    echo "Error: " . $conn->error;
}
?>