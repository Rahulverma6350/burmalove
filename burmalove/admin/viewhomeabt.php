<?php
include("include/header.php");
include("include/conn.php");

$aboutsql = "SELECT * FROM `home_about`";
$resultabout = mysqli_query($conn, $aboutsql);
?>

<div class="container py-4">
  <h4 class="mb-4">About Section List</h4>

  <div class="table-responsive">
    <table class="table table-striped table-hover align-middle" id="myTable">
      <thead class="table-light">
        <tr>
          <th scope="col">#</th>
          <th scope="col">Img</th>
          <th scope="col">Main Subtitle</th>
          <th scope="col">Main Paragrapgh</th>
          <th scope="col">Action</th>
        </tr>
      </thead>
      <tbody>

        <?php
        $i = 1;
        while ($rowview = mysqli_fetch_assoc($resultabout)) {
        ?>
          <tr>
            <th scope="rowview"><?php echo $i; ?></th>

            <td>
              <?php if (!empty($rowview['img'])) { ?>
                <img src="adminimg/<?php echo $rowview['img']; ?>"
                  alt="Image"
                  style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px;">
              <?php } else {
                echo "No Image";
              } ?>
            </td>



            <td><?php echo htmlspecialchars($rowview['maintitle']); ?></td>
            <td><?php echo htmlspecialchars($rowview['mainsubtitle']); ?></td>
  

            <td>
              <div class="d-flex gap-2">
                <a href="edithomeabt.php?eid=<?php echo $rowview['id']; ?>" class="btn btn-sm btn-primary">
                  <i class="fas fa-edit"></i> Edit
                </a>
                <a href="deleteabt.php?didd=<?php echo $rowview['id']; ?>" onclick="return confirm('Are you sure you want to delete this item?');" class="btn btn-sm btn-danger">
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

<?php
include("include/footer.php");
?>