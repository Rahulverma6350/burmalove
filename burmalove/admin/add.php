<?php
include('./include/header.php');
include('./include/conn.php');

if (isset($_POST['submitbtn'])) {

    $title = $_POST['title'];
    $subtitle = $_POST['paragrapgh'];

    // Video Upload Handling
    $video_name = $_FILES['video']['name'];
    $video_tmp = $_FILES['video']['tmp_name'];
      $folder = "video/" . $video_name;

    // Move video to upload folder
    move_uploaded_file($video_tmp, $folder);

    // Insert data into database
    $sqlslider = "INSERT INTO `home_slider`(`video`, `title`, `paragrapgh`) 
                  VALUES ('$folder','$title','$subtitle')";

    $sqlresult = mysqli_query($conn, $sqlslider);

      if($sqlresult){
        echo "<script>alert('Update Successful');window.location.href='view.php';</script>";
    } 
}
?>



<style>
    .video-form {
        background: #fff;
        padding: 32px;
        border-radius: 12px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.08);
        /* max-width: 600px; */
        margin: auto;
    }

    .video-form .floating-label-group {
        position: relative;
        margin-bottom: 24px;
    }

    .video-form .floating-label-group input {
        width: 100%;
        padding: 14px 12px;
        font-size: 16px;
        border-radius: 8px;
        border: 1px solid #ccc;
        background: #fff;
        transition: 0.3s ease all;
    }

    .video-form .floating-label-group input:hover {
        border-color: #007bff;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.2);
    }

    .video-form .floating-label-group input:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.2);
        outline: none;
    }

    .video-form .floating-label-group label {
        position: absolute;
        top: 50%;
        left: 12px;
        transform: translateY(-50%);
        background-color: white;
        padding: 0 4px;
        color: #888;
        font-size: 16px;
        transition: 0.3s ease all;
        pointer-events: none;
    }

    .video-form .floating-label-group input:focus + label,
    .video-form .floating-label-group input:not(:placeholder-shown) + label {
        top: -10px;
        left: 8px;
        font-size: 13px;
        color: #007bff;
    }

    .video-form label:hover {
        color: #007bff;
        cursor: pointer;
    }

    .video-form .form-control-file {
        padding: 10px 0;
    }

    .video-form .form-label {
        font-weight: 600;
        margin-bottom: 8px;
        display: block;
        color: #333;
    }

    .video-form button.submit {
        background: linear-gradient(to right, #007bff, #0056b3);
        color: #fff;
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 14px rgba(0, 123, 255, 0.2);
    }

    .video-form button.submit:hover {
        background: linear-gradient(to right, #0056b3, #003f88);
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0, 123, 255, 0.3);
    }

    @media (max-width: 575px) {
        .video-form {
            padding: 20px;
        }
    }
</style>

<div class="">
    <form method="post" enctype="multipart/form-data" class="video-form">
        <div class="form-group">
            <label for="video" class="form-label">Upload Video</label>
            <input type="file" name="video" id="video" class="form-control form-control-file" accept="video/*" required>
        </div>

        <div class="floating-label-group">
            <input type="text" name="title" id="title" class="form-control" placeholder=" " required>
            <label for="title">Video Title</label>
        </div>

        <div class="floating-label-group">
            <input type="text" name="paragrapgh" id="paragrapgh" class="form-control" placeholder=" " required>
            <label for="paragrapgh">Video Description</label>
        </div>

        <div class="text-start">
            <button type="submit" name="submitbtn" class="submit">🎥 Upload</button>
        </div>
    </form>
</div>







<?php
include('./include/footer.php');
?>