<?php
include("include/header.php");
include("include/conn.php");



$testimonial = "SELECT * FROM `testimonial`";
$resulttestimonial = mysqli_query($conn, $testimonial);


?>


<div class="container py-4">
    <h4 class="mb-4">About Section List</h4>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle" id="myTable">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>paragrapgh</th>
                    <th>img</th>
                    <th>Title</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 1;
                while ($rowTestimoni = mysqli_fetch_assoc($resulttestimonial)) {
                ?>

                    <tr>
                        <th scope="rowview"><?php echo $i; ?></th>
                        <td>
                            <?php if (!empty($rowTestimoni['img'])) { ?>
                                <img src="img/<?php echo $rowTestimoni['img']; ?>"
                                    alt="Image"
                                    style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px;">
                            <?php } else {
                                echo "No Image";
                            } ?>
                        </td>


                        <td><?php echo ($rowTestimoni['paragrapgh']); ?> </td>
                        <td><?php echo ($rowTestimoni['title']); ?></td>


                        <td>
                           
                                <a href="edittestimonial.php?eidi=<?php echo ($rowTestimoni['id']); ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="deleteabt.php?didd=<?php echo ($rowTestimoni['id']); ?>" onclick="return confirm('Are you sure you want to delete this item?');" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </a>
                            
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