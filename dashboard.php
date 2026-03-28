<?php
include 'db.php';

$result = $conn->query("SELECT * FROM members");

while($row = $result->fetch_assoc()){
    echo "ID: " . $row['id'] . " - " . $row['name'] . "<br>";
}
?>