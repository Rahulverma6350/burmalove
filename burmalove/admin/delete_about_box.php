<?php
include("include/header.php");
include("include/conn.php");

if (isset($_GET['ddid'])) {
    $deleteus = intval($_GET['ddid']); // sanitize

    $delteaboutsql = "DELETE FROM `index_about_box` WHERE id='$deleteus'";
    $deletesqll = mysqli_query($conn, $delteaboutsql);

    if ($deletesqll) {
        echo "<script type='text/javascript'>
                alert('Deleted Successfully');
                window.location.href='view_about_box.php';
              </script>";
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}
?>

<?php include("include/footer.php"); ?>
