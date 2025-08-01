<?php
include("include/header.php");
include("include/conn.php");

// Delete Record
if (isset($_GET['didm'])) {
    $menufood = (int)$_GET['didm'];
    mysqli_query($conn, "DELETE FROM `food_menu` WHERE id='$menufood'");
}

// Corrected JOIN Query
$sql = "SELECT * FROM `food_menu`";
$result = mysqli_query($conn, $sql);
?>

<div class="container py-4">
    <h4 class="mb-4">🍽️ Food Menu with Category and Items</h4>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle" id="myTable">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Description</th>               
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td>
                            <img src="uploads/food/<?= htmlspecialchars($row['img']) ?>" width="80" height="60" style="object-fit:cover; border-radius:6px;">
                        </td>
                        <td><?= htmlspecialchars($row['title']) ?></td>
                        <td><?= htmlspecialchars($row['paragrapgh']) ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include("include/footer.php"); ?>
