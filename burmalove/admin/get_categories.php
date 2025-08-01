<?php
include("include/conn.php");

$id_location = $_GET['id_location'] ?? 0;

$query = "SELECT * FROM category WHERE id_location = '$id_location'";
$result = mysqli_query($conn, $query);

$categories = [];
while ($row = mysqli_fetch_assoc($result)) {
    $categories[] = $row;
}

header('Content-Type: application/json');
echo json_encode($categories);
