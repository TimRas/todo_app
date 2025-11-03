<?php
$conn = new mysqli('localhost', 'root', '', 'todo_db'); 

if ($conn->connect_error) {
    die("Verbinding mislukt: " . $conn->connect_error);
}
echo "Verbinding succesvol!";

// Check of tabel 'tasks' bestaat
$result = $conn->query("SHOW TABLES LIKE 'tasks'");
if ($result->num_rows > 0) {
    echo "Tabel 'tasks' bestaat!";
} else {
    echo "Tabel 'tasks' bestaat niet!";
}
?>