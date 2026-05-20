<?php
include 'db.php';

$sql = "SELECT * FROM votes";
$result = $conn->query($sql);

echo "<h2>Votes</h2>";

while ($row = $result->fetch_assoc()) {
    echo "User ID: ".$row['user_id']." | ";
    echo "Candidate ID: ".$row['candidate_id']."<br>";
}
?>