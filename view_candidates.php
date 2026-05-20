<?php
include 'db.php';

$sql = "SELECT * FROM candidates";
$result = $conn->query($sql);

echo "<h2>Candidates</h2>";

while ($row = $result->fetch_assoc()) {

    echo "<div style='margin-bottom:10px;'>";
    echo "<img src='".$row['image']."' width='80'><br>";
    echo "Name: ".$row['name']."<br>";
    echo "Party: ".$row['party']."<br>";
    echo "Position: ".$row['position']."<br>";
    echo "</div><hr>";
}
?>