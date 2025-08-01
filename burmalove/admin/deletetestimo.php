<?php
include("include/header.php");
include("include/conn.php");


if(isset($_GET ['Tdid'])) 
$testid = $_GET['Tdid'];

 $testimonialsql = "DELETE FROM `testimonial` WHERE id='$testid'";
 $deleteSql = mysqli_query($conn,  $testimonialsql );


 if($deletesql){

      echo"<script type='text/javascript'>window.location.href='testimonialview.php';</script>";
     exit();
}
?>



<?php include("include/footer.php");?>