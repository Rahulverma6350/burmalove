<?php
include("include/conn.php");

// Check if ID is provided
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // First fetch image name to delete the image from folder (optional but recommended)
    $imgQuery = mysqli_query($conn, "SELECT img FROM food_menu_list WHERE id_food_list = $id");
    if ($imgData = mysqli_fetch_assoc($imgQuery)) {
        $imgPath = "uploads/food/" . $imgData['img'];
        if (file_exists($imgPath)) {
            unlink($imgPath); // delete the image file
        }
    }

    // Now delete the database record
    $deleteQuery = "DELETE FROM food_menu_list WHERE id_food_list = $id";

    if (mysqli_query($conn, $deleteQuery)) {
        echo "<script>alert('Food item deleted successfully!'); window.location.href='viewfood_menu.php';</script>";
    } else {
        echo "<script>alert('Error deleting item: " . mysqli_error($conn) . "'); window.location.href='viewfood_menu.php';</script>";
    }
} else {
    // Redirect if no ID provided
    header("Location: viewfood_menu.php");
    exit();
}
?>
