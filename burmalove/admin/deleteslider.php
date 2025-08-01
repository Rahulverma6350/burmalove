<?php
include("include/header.php");
include("include/conn.php");


if(isset ($_GET ['did']))

$deleteid = $_GET ['did'];
$deletesql = "DELETE FROM `home_slider` WHERE id='$deleteid'";
$sqldelete = mysqli_query($conn,$deletesql);



 if($sqldelete){

    echo"<script type='text/javascript'>window.location.href='view.php';</script>";
     exit();
 }
?>







<?php include ("include/footer.php");?>