<?php
include 'config.php';
$result = $conn->query("SELECT Event_Id, Event_Name FROM event");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo "ID: " . $row['Event_Id'] . " - Name: " . $row['Event_Name'] . "\n";
    }
} else {
    echo "Error: " . $conn->error;
}
?>