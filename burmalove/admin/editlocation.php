<?php
include("include/header.php");
include("include/conn.php");

$editlocation = $_GET['elocat'];
$locationnsql = "SELECT * FROM `location` WHERE id_location = '$editlocation'";
$info = mysqli_query($conn, $locationnsql);
$infosql = mysqli_fetch_assoc($info);

if (isset($_POST['submitBtn'])) {
    $location_name   = $_POST['title'];
    $address         = $_POST['address'];
    $phone           = $_POST['phone'];
    $email           = $_POST['email'];
    $time_tabel      = $_POST['time_tabel'];
    $instagram_link  = $_POST['instagram_link'];
    $facebook_link   = $_POST['facebook_link'];

    $updateloc = "UPDATE `location` SET 
                    `location_name`='$location_name',
                    `address`='$address',
                    `phone`='$phone',
                    `email`='$email',
                    `time_tabel`='$time_tabel',
                    `instagram_link`='$instagram_link',
                    `facebook_link`='$facebook_link'
                 WHERE id_location = '$editlocation'";

    $localresult = mysqli_query($conn, $updateloc);

    if ($localresult) {
        echo "<script>alert('Location updated successfully'); window.location.href='viewlocation.php';</script>";
    } else {
        echo "<script>alert('Update failed: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!-- Form Design remains same. Just corrected input names below -->
<form method="post" enctype="multipart/form-data" class="custom-form" id="aboutForm">
    <div class="row">
        <!-- Location -->
        <div class="col-md-12">
            <div class="floating-label-group">
                <input type="text" name="title" value="<?= $infosql['location_name'] ?>" placeholder=" " required />
                <label>Location</label>
            </div>
        </div>

        <!-- Address -->
        <div class="col-md-12">
            <div class="floating-label-group">
                <input type="text" name="address" value="<?= $infosql['address'] ?>" placeholder=" " required />
                <label>Address</label>
            </div>
        </div>

        <!-- Phone -->
        <div class="col-md-12">
            <div class="floating-label-group">
                <input type="text" name="phone" value="<?= $infosql['phone'] ?>" placeholder=" " required />
                <label>Phone</label>
            </div>
        </div>

        <!-- Email -->
        <div class="col-md-12">
            <div class="floating-label-group">
                <input type="email" name="email" value="<?= $infosql['email'] ?>" placeholder=" " required />
                <label>Email</label>
            </div>
        </div>

        <!-- Time Table -->
        <div class="col-md-12">
            <div class="floating-label-group">
                <input type="text" name="time_tabel" value="<?= $infosql['time_tabel'] ?>" placeholder=" " />
                <label>Time Table</label>
            </div>
        </div>

        <!-- Instagram Link -->
        <div class="col-md-12">
            <div class="floating-label-group">
                <input type="url" name="instagram_link" value="<?= $infosql['instagram_link'] ?>" placeholder=" " />
                <label>Instagram Link</label>
            </div>
        </div>

        <!-- Facebook Link -->
        <div class="col-md-12">
            <div class="floating-label-group">
                <input type="url" name="facebook_link" value="<?= $infosql['facebook_link'] ?>" placeholder=" " />
                <label>Facebook Link</label>
            </div>
        </div>

        <!-- Submit -->
        <div class="text-start">
            <button type="submit" name="submitBtn" class="submit">➤ Update</button>
        </div>
    </div>
</form>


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
        color: #333;
        transition: all 0.3s ease;
        display: inline-block;
    }

    .custom-form .form-control {
        border-radius: 8px;
        border: 1px solid #ccc;
        padding: 10px 14px;
        transition: all 0.3s ease;
    }

    .custom-form .form-control:hover,
    .custom-form .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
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
        padding: 14px 12px;
        font-size: 16px;
        border-radius: 8px;
        border: 1px solid #ccc;
        transition: all 0.3s ease;
        background-color: white;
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
</style>

<?php include("include/footer.php"); ?>