<?php
include ("include/header.php");
include ("include/conn.php");

$editID = $_GET['eid'];
$homeSql= "SELECT * FROM `home_slider` WHERE `id`='$editID'"; 
$resulthome = mysqli_query($conn, $homeSql);
$resulttfeatch = mysqli_fetch_assoc($resulthome);

if (isset($_POST['updateBtn'])) {
    
    $title = $_POST['title'];
    $subtitle = $_POST['paragrapgh'];

    // Check video file
    if (!empty($_FILES['video']['name'])) {
        $video_name = $_FILES['video']['name'];
        $video_tmp = $_FILES['video']['tmp_name'];
        $folder = "video/" . $video_name;

        move_uploaded_file($video_tmp, $folder);
    } else {
        // If no new video uploaded, keep the old one
        $folder = $resulttfeatch['video'];
    }

    // Update Query
    $updateSql = "UPDATE `home_slider` SET 
                  `video`='$folder', 
                  `title`='$title', 
                  `paragrapgh`='$subtitle' 
                  WHERE id='$editID'";
                  
    $updatQuer = mysqli_query($conn, $updateSql);

    if($updatQuer){
        echo "<script>alert('Update Successful');window.location.href='view.php';</script>";
    } else {
        echo "<script>alert('Update Failed');</script>";
    }
}
?>



<form method="post" enctype="multipart/form-data" style="padding: 32px;">

    <video width="400" controls>
        <source src="<?php echo $resulttfeatch['video']; ?>" type="video/mp4">
    </video>

    <div class="mb-3">
        <label for="video">Video</label>
        <input type="file" name="video" class="form-control" accept="video/*">
    </div>

    <div class="mb-3">
        <label for="title">Title</label>
        <input type="text" name="title" class="form-control" placeholder="Enter the title"
            value="<?php echo $resulttfeatch['title']; ?>">
    </div>

    <div class="mb-3">
        <label for="paragraph">Paragraph</label>
        <input type="text" name="paragrapgh" class="form-control" placeholder="Enter the paragraph"
            value="<?php echo $resulttfeatch['paragrapgh']; ?>">
    </div>

    <button type="submit" name="updateBtn" class="submit" style="background: #000000; color: #fff; border: beige; padding: 6px 20px;">
        Update
    </button>
</form>


<!-- <form method="post" enctype="multipart/form-data" style="padding: 32px;">
               
    <video width="400" controls>
    <source src="<?php echo $resulttfeatch['video']; ?>" type="video/mp4">
    Your browser does not support the video tag.
     </video>


      <div class="mb-3">
        <label for="video">Video</label>
        <input type="file" name="video" class="form-control" accept="video/*" >
    </div>

    <div class="mb-3">
        <label for="title">Title</label>
        <input type="text" name="title" class="form-control" placeholder="Enter the title" value="<?php echo $resulttfeatch['title'] ?>">
    </div>

    <div class="mb-3">
        <label for="paragraph">Paragraph</label>
        <input type="text" name="paragrapgh" class="form-control" placeholder="Enter the paragraph" value="<?php echo $resulttfeatch['paragrapgh'] ?>">

    </div>

    <button type="submit" name="updateBtn" class="submit" style="background: #000000;
    color: #ffff;border: beige;padding: 6px 20px;">update</button>

</form> -->






<?php
include ("include/footer.php");

?>