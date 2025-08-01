<?php
include("include/header.php");
include("include/conn.php");

if (isset($_GET['didd'])) {
    $deletD = $_GET['didd'];
    $abtdeletesql = "DELETE FROM `home_about` WHERE id='$deletD'";
    $deletesql = mysqli_query($conn, $abtdeletesql);

    if ($deletesql) {
        echo "<script type='text/javascript'>window.location.href='viewhomeabt.php';</script>";
        exit();
    } else {
        echo "<script>alert('Delete failed.');</script>";
    }
} else {
    echo "<script>alert('Invalid ID'); window.location.href='viewhomeabt.php';</script>";
}
?>

<?php include("include/footer.php"); ?>
