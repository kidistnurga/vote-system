<?php
include 'db.php';

$result = $conn->query("SELECT * FROM candidates ORDER BY votes DESC");

echo "<h2>Results</h2>";

while ($row = $result->fetch_assoc()) {
    echo $row['name'] . " - " . $row['votes'] . "<br>";
}
?>