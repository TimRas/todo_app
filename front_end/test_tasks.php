<?php
include '../database/db.php'; // juiste pad naar db.php

$sql = "SELECT * FROM tasks";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"] . " - Taak: " . $row["task_name"] . "<br>";
    }
} else {
    echo "Geen taken gevonden";
}
?>