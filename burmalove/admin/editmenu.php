<?php

include("include/header.php");
include("include/conn.php");



$menu = $_GET['Mdid'];
$menusql = "SELECT * FROM `food_menu` WHERE id='$menu'";
$foodmenu = mysqli_query($conn, $menusql);
$foodmenuMain = mysqli_fetch_assoc($foodmenu);


if (isset($_POST['submitBtn'])) {

    $title = $_POST['title'];
    $paragrapgh = $_POST['paragrapgh'];
    $menu_title = $_POST['menu_title'];

    $img = $_FILES['img']['name'];
    $imgPath = $_FILES['img']['tmp_name'];

    $targetDir = '.img/';
    $folderName = $targetDir . basename($img);

    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    if (!move_uploaded_file($imgPath, $folderName)) {
        die('Failed to upload main image.');
    }

    $menu = "UPDATE `food_menu` SET `img`='$img',`title`='$title',`paragrapgh`='$paragrapgh',`menu_title`='$menu_title' WHERE id='$menu'";
    $foodbakery = mysqli_query($conn, $menu);
}
?>

<style>
    .custom-form {
        background: #ffffff;
        border-radius: 12px;
        padding: 32px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    .custom-form label {
        font-weight: 600;
        margin-bottom: 6px;
        color: #333;
        transition: all 0.3s ease;
        display: inline-block;
    }

    .custom-form label:hover {
        color: #007bff;
        cursor: pointer;
        transform: translateX(3px);
    }

    .custom-form .form-control {
        border-radius: 8px;
        border: 1px solid #ccc;
        padding: 10px 14px;
        transition: all 0.3s ease;
    }

    .custom-form .form-control:hover {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.2);
    }

    .custom-form .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
        outline: none;
    }

    .custom-form button.submit {
        background: linear-gradient(to right, #007bff, #0056b3);
        color: #fff;
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 14px rgba(0, 123, 255, 0.2);
    }

    .custom-form button.submit:hover {
        background: linear-gradient(to right, #0056b3, #003f88);
        transform: translateY(-2px) scale(1.03);
        box-shadow: 0 8px 24px rgba(0, 123, 255, 0.4);
    }

    @media (max-width: 767px) {
        .custom-form {
            padding: 20px;
        }
    }

    .floating-label-group {
        position: relative;
        margin-bottom: 24px;
    }

    .floating-label-group input {
        width: 100%;
        padding: 14px 12px 14px 12px;
        font-size: 16px;
        border-radius: 8px;
        border: 1px solid #ccc;
        outline: none;
        transition: all 0.3s ease;
    }

    .floating-label-group input:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.2);
    }

    .floating-label-group label {
        position: absolute;
        top: 50%;
        left: 12px;
        transform: translateY(-50%);
        font-size: 16px;
        color: #888;
        background-color: white;
        padding: 0 4px;
        pointer-events: none;
        transition: 0.3s ease all;
    }

    .floating-label-group input:focus+label,
    .floating-label-group input:not(:placeholder-shown)+label {
        top: -10px;
        left: 8px;
        font-size: 13px;
        color: #007bff;
    }

    .floating-label-group input:hover {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.15);
    }
</style>

<form method="post" enctype="multipart/form-data" class="custom-form" id="aboutForm">
    <div class="row">

        <div class="col-md-12 mb-4">
            <div class="form-group">
                <label for="img">Image</label>
                <input type="file" name="img" id="img" value="<?php echo $foodmenuMain['img']; ?>" class="form-control">
            </div>
        </div>

        <div class="col-md-12">
            <div class="floating-label-group">
                <input type="text" name="title" value="<?php echo $foodmenuMain['title']; ?>" id="title" placeholder=" " />
                <label for="title">Title</label>
            </div>
        </div>

        <div class="col-md-12">
            <div class="floating-label-group">
                <input type="text" name="paragrapgh" id="paragraph" value="<?php echo $foodmenuMain['paragrapgh']; ?>" placeholder=" " />
                <label for="paragraph">Paragraph</label>
            </div>
        </div>

        <div class="col-md-12">
            <div class="floating-label-group">
                <input type="text" name="menu_title" id="menu_title" value="<?php echo $foodmenuMain['menu_title']; ?>" placeholder=" " />
                <label for="paragraph">Paragraph</label>
            </div>
        </div>


        <div class="text-start">
            <button type="submit" name="submitBtn" class="submit">➤ update</button>
        </div>
    </div>
</form>

<?php include("include/footer.php"); ?>