<?php
include 'db.php';

$sql = "SELECT * FROM users";
$result = $conn->query($sql);

echo "<h2>Voters List</h2>";

while ($row = $result->fetch_assoc()) {
    echo "ID: ".$row['id']." | ";
    echo "Name: ".$row['first_name']." | ";
    echo "Voter Code: ".$row['voter_code']."<br>";
}
?>