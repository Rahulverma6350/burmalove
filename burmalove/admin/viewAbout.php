<?php
include("include/header.php");
include("include/conn.php");

$aboutt = "SELECT * FROM `about`";
$resultabout = mysqli_query($conn, $aboutt);

?>

<div class="container py-4">
    <h4 class="mb-4">About Section List</h4>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle" id="myTable">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 1;
                while ($about = mysqli_fetch_assoc($resultabout)) {
                ?>
                <tr>
                    <th scope="row"><?php echo $i; ?></th>
                    <td>
                        <?php if (!empty($about['img'])) { ?>
                            <img src="img/<?php echo $about['img']; ?>" alt="Image"
                                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px;">
                        <?php } else { echo "No Image"; } ?>
                    </td>
                    <td><?php echo $about['title']; ?></td>
                    <td><?php echo substr(strip_tags($about['summernote']), 0, 100) . '...'; ?></td>
                    <td>
                        <a href="aboutEdit.php?abteid=<?php echo $about['id']; ?>" class="btn btn-sm btn-primary">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="deleteAbout.php?didABT=<?php echo $about['id']; ?>" onclick="return confirm('Are you sure you want to delete this item?');" class="btn btn-sm btn-danger">
                            <i class="fas fa-trash-alt"></i> Delete
                        </a>
                    </td>
                </tr>
                <?php $i++; } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include("include/footer.php"); ?>
