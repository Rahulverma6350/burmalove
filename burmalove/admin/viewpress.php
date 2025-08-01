<?php
include("include/header.php");
include("include/conn.php");


$abtpress = "SELECT * FROM `about_press`";
$infopress = mysqli_query($conn, $abtpress);


if (isset($_GET['didp'])) {
    $deletep = ($_GET['didp']);
    $deletesqll = "DELETE FROM `about_press` WHERE id='$deletep'";
    $resultt = mysqli_query($conn, $deletesqll);
    
if($resultt){

      echo"<script type='text/javascript'>window.location.href='viewpress.php';</script>";
     exit();
}
}
?>




<div class="container py-4">
    <h4 class="mb-4">About Section List</h4>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle" id="myTable">
            <thead class="table-light">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Img</th>
                    <th scope="col">title</th>
                    <th scope="col">Paragrapgh</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>

                <?php
                $i = 1;
                while ($rowviewBOX = mysqli_fetch_assoc($infopress)) {
                ?>
                    <tr>
                        <th scope="row"><?php echo $i; ?></th>

                        <!-- Image -->
                        <td>
                            <?php if (!empty($rowviewBOX['img'])) { ?>
                                <img src="img/<?php echo $rowviewBOX['img']; ?>" alt="Image"
                                    style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px;">
                            <?php } else {
                                echo "No Image";
                            } ?>
                        </td>
                        <td><?php echo htmlspecialchars($rowviewBOX['title']); ?></td>
                        <td><?php echo htmlspecialchars($rowviewBOX['paragrapgh']); ?></td>


                        <!-- Actions -->
                        <td>
                            <div class="d-flex gap-2">
                                <a href="editpress.php?pdid=<?php echo $rowviewBOX['id']; ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                <a href="viewpress.php?didp=<?php echo $rowviewBOX['id'] ?>" onclick="return confirm(' are you delete  ');" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php
                    $i++;
                }
                ?>

            </tbody>
        </table>
    </div>
</div>


<?php include("include/footer.php"); ?>