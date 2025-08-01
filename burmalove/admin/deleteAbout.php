<?php
include("include/header.php");
include("include/conn.php");


if(isset($_GET['didABT']))
$deleteus = $_GET['didABT'];
$delteaboutsql = "DELETE FROM `index_about_box` WHERE id='$deleteus'";
$deletesqll = mysqli_query($conn,$delteaboutsql);


if($deletesqll){

      echo"<script type='text/javascript'>window.location.href='viewAbout.php';</script>";
     exit();
}
?>



<?php include("include/footer.php"); ?>