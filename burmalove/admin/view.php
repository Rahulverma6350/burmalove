<?php
include("include/header.php");
include("include/conn.php");

$homeSql = "SELECT * FROM `home_slider`";
$resulthome = mysqli_query($conn, $homeSql);

?>

<table class="table table-striped table-hover">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">video </th>
            <th scope="col">Title </th>
            <th scope="col">paragrapgh</th>
            <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>

        <?php
        $i = 1;
        while ($row = mysqli_fetch_assoc($resulthome)) {
        ?>

            <tr>
                <th scope="row"> <?php echo $i  ?></th>

            
                   

                   <td> 
                    <video width="320" height="240" controls>
                    <source src="<?php echo $row['video']; ?>" type="video/mp4">
                    </video> </td>
              
                <td><?php echo $row['title'] ?></td>
                <td><?php echo $row['paragrapgh'] ?></td>
                <td>
                    <a href="editslider.php?eid=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
    
                    <a href="deleteslider.php?did=<?php echo $row ['id']; ?>" onclick="return confirm('Are you sure you want to delete this home slider?');" class="btn btn-danger btn-sm">Delete</a>
                </td>
                <td>
                <?php
                $i++;
            }
                ?>

                </td>

            </tr>

    </tbody>
</table>






<?php
include("include/footer.php");
?>