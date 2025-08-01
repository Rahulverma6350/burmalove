<?php
include("include/header.php");
include("include/conn.php");


$viewlocation = "SELECT * FROM `location`";
$locedsql = mysqli_query($conn, $viewlocation);


if (isset ($_GET['didL'] )){
$locationsql = $_GET['didL'];
$deque = "DELETE FROM `location` WHERE id_location ='$locationsql'";
$deletesqll = mysqli_query($conn,$deque);


}
?>



<div class="container py-4">
    <h4 class="mb-4">About Section List</h4>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle" id="myTable">
            <thead class="table-light">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">location</th>
                    <th scope="col">address</th>
                    <th scope="col">phone</th>
                    <th scope="col">time_tabel</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>

                <?php
                $i = 1;
                while ($rowviewBOX = mysqli_fetch_assoc($locedsql)) {
                ?>
                    <tr>
                        <th scope="row"><?php echo $i; ?></th>



                        <td><?php echo htmlspecialchars($rowviewBOX['location_name']); ?></td>
                        <td><?php echo htmlspecialchars($rowviewBOX['address']); ?></td>
                        <td><?php echo htmlspecialchars($rowviewBOX['phone']); ?></td>
                        <td><?php echo htmlspecialchars($rowviewBOX['time_tabel']); ?></td>


                        <!-- Actions -->
                        <td>
                            <div class="d-flex gap-2">
                                <a href="editlocation.php?elocat=<?php echo $rowviewBOX['id_location']; ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                <a href="viewlocation.php?didL=<?php echo $rowviewBOX['id_location'] ?>" onclick="return confirm(' are you delete  ');" class="btn btn-sm btn-danger">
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