<?php
include("include/header.php");
include("include/conn.php");



$editID = $_GET['eidi'];
$homeSql = "SELECT * FROM `testimonial` WHERE `id`='$editID'";
$resulthome = mysqli_query($conn, $homeSql);
$resulttfeatch = mysqli_fetch_assoc($resulthome);



if (isset($_POST['submitBtn'])) {

    $title = $_POST['title'];
    $paragrapgh = $_POST['paragrapgh'];

    // handle image upload
    $img = $_FILES['img']['name'];
    $imgPath = $_FILES['img']['tmp_name'];

    if (!empty($img)) {
        $folderName = "img/" . basename($img);
        move_uploaded_file($imgPath, $folderName);

        $testieditsql = "UPDATE `testimonial` SET `paragrapgh`='$paragrapgh',`img`='$img',`title`='$title' WHERE id='$editID'";
        $updatQuer = mysqli_query($conn, $testieditsql);


        if ($updatQuer) {
            echo "<script>alert('Update Successful');window.location.href='testimonialview.php';</script>";
        } else {
            echo "<script>alert('Update Failed');</script>";
        }
    }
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


        <div class="col-md-12">
            <div class="floating-label-group">
                <input type="text" name="paragrapgh" value=<?php echo $resulttfeatch['paragrapgh'] ?> id="paragraph" placeholder=" " />
                <label for="paragraph">Paragraph</label>
            </div>
        </div>



        <div class="col-md-12 mb-4">
            <div class="form-group">
                <label for="img">Image</label>
                <input type="file" name="img" value=<?php echo $resulttfeatch['img'] ?> id="img" class="form-control">
                 <?php if (!empty($resultabt['img'])) { ?>
                    <img src="img/<?php echo $resultabt['img']; ?>" alt="Current Image" style="height: 60px; margin-top: 10px; border-radius: 6px;">
                <?php } ?>
            </div>
        </div>


        <div class="col-md-12">
            <div class="floating-label-group">
                <input type="text" name="title" value=<?php echo $resulttfeatch['title'] ?> id="title" placeholder=" " />
                <label for="title">Title</label>
            </div>
        </div>


        <div class="text-start">
            <button type="submit" name="submitBtn" class="submit">➤ Submit</button>
        </div>
    </div>
</form>




<?php
include("include/footer.php");

?>