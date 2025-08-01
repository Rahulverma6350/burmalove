<?php
include("include/header.php");
include("include/conn.php");

$aboutsqlBOX = "SELECT * FROM `index_about_box`";
$resultaboutBOX = mysqli_query($conn, $aboutsqlBOX);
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
          <th scope="col">Main Title</th>
          <th scope="col">Action</th>
        </tr>
      </thead>
      <tbody>

        <?php
        $i = 1;
        while ($rowviewBOX = mysqli_fetch_assoc($resultaboutBOX)) {
        ?>
          <tr>
            <th scope="row"><?php echo $i; ?></th>

            <!-- Image -->
            <td>
              <?php if (!empty($rowviewBOX['img'])) { ?>
                <img src="./assets/img/admg/<?php echo $rowviewBOX['img']; ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px;">
              <?php } else {
                echo "No Image";
              } ?>
            </td>

            <!-- Sub Title -->
            <td><?php echo htmlspecialchars($rowviewBOX['title']); ?></td>

            <!-- Paragraph -->
            <td><?php echo htmlspecialchars($rowviewBOX['paragraph']); ?></td>

            <!-- Main Title -->
            <td><?php echo htmlspecialchars($rowviewBOX['maintitle']); ?></td>

            <!-- Actions -->
            <td>
              <div class="d-flex gap-2">
                <a href="edit_about_box.php?eidbo=<?php echo $rowviewBOX['id']; ?>" class="btn btn-sm btn-primary">
                  <i class="fas fa-edit"></i> Edit
                </a>

                <a href="delete_about_box.php?ddid=<?php echo $rowviewBOX['id']; ?>" onclick="return confirm('Are you sure you want to delete this item?');" class="btn btn-sm btn-danger">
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
