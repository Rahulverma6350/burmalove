<?php
include('./include/conn.php');

$category_name = isset($_POST['category_name']) ? trim($_POST['category_name']) : '';
$id_location = isset($_POST['id_location']) ? (int)$_POST['id_location'] : 0;

if (!empty($category_name) && $id_location > 0) {
    $category_name = mysqli_real_escape_string($conn, $category_name);

    $insertQuery = "INSERT INTO category (category_name, id_location) VALUES ('$category_name', $id_location)";
    
    if (mysqli_query($conn, $insertQuery)) {
        echo '<div class="alert alert-success">✅ Category added successfully!</div>';
    } else {
        echo '<div class="alert alert-danger">❌ Error: ' . mysqli_error($conn) . '</div>';
    }
} else {
    echo '<div class="alert alert-warning">⚠️ Please fill all fields properly.</div>';
}
