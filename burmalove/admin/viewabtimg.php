<?php
include("include/header.php");
include("include/conn.php");



$imgsql = "SELECT * FROM `about_img`";
$resultimg = mysqli_query($conn,$imgsql);




?>





<div class="container py-4">
    <h4 class="mb-4">About Section List</h4>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle" id="myTable">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 1;
                while ($aboutimg = mysqli_fetch_assoc($resultimg)) {
                ?>
                <tr>
                    <th scope="row"><?php echo $i; ?></th>
                    <td>
                        <?php if (!empty($aboutimg['img'])) { ?>
                            <img src="img/<?php echo $aboutimg['img']; ?>" alt="Image"
                                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px;">
                        <?php } else { echo "No Image"; } ?>
                    </td>
                   
                    <td>
                        <a href="editimgabout.php?abteid=<?php echo $aboutimg['id']; ?>" class="btn btn-sm btn-primary">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="deleteimgabt.php?didABT=<?php echo $aboutimg['id']; ?>" onclick="return confirm('Are you sure you want to delete this item?');" class="btn btn-sm btn-danger">
                            <i class="fas fa-trash-alt"></i> Delete
                        </a>
                    </td>
                </tr>
                <?php $i++; } ?>
            </tbody>
        </table>
    </div>
</div>




<?php include("include/footer.php");?>