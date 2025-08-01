<?php
include("include/conn.php");

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Get image to delete
    $getImg = mysqli_fetch_assoc(mysqli_query($conn, "SELECT img FROM food_menu_list WHERE id = $id"));
    $imagePath = "uploads/food/" . $getImg['img'];

    // Delete image file
    if (file_exists($imagePath)) {
        unlink($imagePath);
    }

    // Delete DB record
    $delete = mysqli_query($conn, "DELETE FROM food_menu_list WHERE id = $id");

    if ($delete) {
        echo "<script>alert('Item deleted'); window.location.href='viewfood_menu.php';</script>";
    } else {
        echo "<script>alert('Delete failed');</script>";
    }
}
?>
