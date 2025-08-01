<?php
include("include/conn.php");

if (isset($_POST['submitBtn'])) {
    $title = $_POST['title'];
    $paragrapgh = $_POST['paragrapgh'];

    $img = $_FILES['img']['name'];
    $imgPath = $_FILES['img']['tmp_name'];

    $targetDir = 'uploads/food/';
    $folderName = $targetDir . basename($img);

    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    if (!move_uploaded_file($imgPath, $folderName)) {
        die('Failed to upload main image.');
    }

    $menu = "INSERT INTO `food_menu` (`img`, `title`, `paragrapgh`) 
             VALUES ('$img', '$title', '$paragrapgh')";

    $addmenu = mysqli_query($conn, $menu);

    if ($addmenu) {
        header("Location: viewmeu.php");
        exit();
    } else {
        echo "<script>alert('Failed to insert data: " . mysqli_error($conn) . "');</script>";
    }
}

include("include/header.php");
?>

<style>
    .video-form {
        background: #fff;
        padding: 32px;
        border-radius: 12px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.08);
        margin: auto;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .video-form .form-label {
        font-weight: bold;
        margin-bottom: 6px;
        display: block;
    }

    .video-form .form-control {
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
    }

    .btn-primary {
        background-color: #007bff;
        color: #fff;
        padding: 12px 24px;
        border: none;
        border-radius: 6px;
        font-weight: bold;
        transition: 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #0056b3;
    }
</style>

<div class="container mt-5">
    <form method="post" enctype="multipart/form-data" class="video-form">

        <!-- Upload Image -->
        <div class="form-group">
            <label class="form-label">Image</label>
            <input type="file" name="img" class="form-control" required>
        </div>

        <!-- Title -->
        <div class="form-group">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <!-- Paragraph -->
        <div class="form-group">
            <label class="form-label">Paragraph</label>
            <input type="text" name="paragrapgh" class="form-control" required>
        </div>

        <button type="submit" name="submitBtn" class="btn btn-primary">Submit</button>
    </form>
</div>



<?php include("include/footer.php"); ?>
