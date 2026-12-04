<?php
$students = array(
    array("Name" => "Mohammad", "Total" => 4),
    array("Name" => "Fahad", "Total" => 3.5)
);
header("Content-Type: application/json");
echo json_encode($students);
?>