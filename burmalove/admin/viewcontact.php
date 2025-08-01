<?php
include("include/header.php");
include("include/conn.php");

$contact = "SELECT * FROM `contact_us`";
$resultcontact = mysqli_query($conn, $contact);
?>



<div class="container py-4">
    <h4 class="mb-4">Contact Section List</h4>

    <div class="table-responsive">
        <table id="myTable" class="table table-striped table-hover align-middle">
    <thead class="table-light">
        <tr>
            <th>#</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Description</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 1;
        while ($contact = mysqli_fetch_assoc($resultcontact)) {
        ?>
        <tr>
            <th scope="row"><?php echo $i; ?></th>
            <td><?php echo $contact['firstname']  ?></td>
            <td><?php echo $contact['lastname']  ?></td>
            <td><?php echo $contact['email']  ?></td>
            <td><?php echo $contact['phone']  ?></td>
            <td><?php echo $contact['paragrapgh']  ?></td>
        </tr>
        <?php $i++; } ?>
    </tbody>
</table>

<!-- ✅ Initialize DataTable (Put before </body> or inline script) -->
<script>
    $(document).ready(function () {
        $('#myTable').DataTable();
    });
</script>
    </div>
</div>


<?php include("include/footer.php");?>