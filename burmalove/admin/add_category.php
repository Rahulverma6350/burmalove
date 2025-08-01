<?php
include('./include/header.php');
include('./include/conn.php');

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category_name = isset($_POST['category_name']) ? trim($_POST['category_name']) : '';
    $id_location = isset($_POST['id_location']) ? (int)$_POST['id_location'] : 0;

    if (!empty($category_name) && $id_location > 0) {
        $category_name = mysqli_real_escape_string($conn, $category_name);

        $insertQuery = "INSERT INTO category (category_name, id_location) VALUES ('$category_name', $id_location)";

        if (mysqli_query($conn, $insertQuery)) {
            echo "<script>alert('✅ Category added successfully!'); window.location.href='add_category.php';</script>";
        } else {
            echo "<script>alert('❌ Error: " . mysqli_error($conn) . "');</script>";
        }
    } else {
        echo "<script>alert('Please fill all fields.');</script>";
    }
}
?>

<div class="container mt-5">
    <h3 class="text-center mb-4">📍 Select a Location</h3>
    <div class="row">
        <?php
        $query = "SELECT * FROM location";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0):
            while ($boxlocation = mysqli_fetch_assoc($result)):
                $locId = $boxlocation['id_location'];
                $locName = addslashes($boxlocation['location_name']);
        ?>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100 location-card border-primary" style="cursor: pointer;" onclick="showForm(<?= $locId ?>, '<?= $locName ?>')">
                        <div class="card-body text-center">
                            <h5 class="card-title text-primary"><?= htmlspecialchars($boxlocation['location_name']) ?></h5>
                            <p class="card-text">Click to manage category for this location.</p>
                        </div>
                    </div>
                </div>
            <?php endwhile;
        else: ?>
            <p class="text-danger">No locations found.</p>
        <?php endif; ?>
    </div>

    <!-- Hidden Category Form -->
    <div id="categoryForm" class="mt-5 p-4 rounded shadow bg-light" style="display: none;">
        <h4 class="text-center text-success mb-3">📂 Add Category</h4>

        <!-- Selected Location Name -->
        <div class="mb-3">
            <strong>Selected Location:</strong>
            <span id="selectedLocationName" class="text-primary fw-bold"></span>
        </div>

        <!-- Category Form -->
        <form id="addCategoryForm" method="post">
            <input type="hidden" name="id_location" id="selectedLocationId">

            <div class="mb-3">
                <label for="category_name" class="form-label">📝 Category Name</label>
                <input type="text" name="category_name" class="form-control" id="category_name" placeholder="Enter category name" required>
            </div>

            <button type="submit" class="btn btn-success">✅ Add Category</button>
        </form>

        <!-- Success Message -->
        <div id="messageBox" class="mt-3"></div>


    </div>
</div>

<script>
    function showForm(id, name) {
        document.getElementById('selectedLocationId').value = id;
        document.getElementById('selectedLocationName').textContent = name;
        document.getElementById('categoryForm').style.display = 'block';
        window.scrollTo({
            top: document.getElementById('categoryForm').offsetTop - 100,
            behavior: 'smooth'
        });
    }
</script>


<script>
document.getElementById('addCategoryForm').addEventListener('submit', function (e) {
    e.preventDefault(); // prevent full form submit

    const formData = new FormData(this);

    fetch('ajax_add_category.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.text())
    .then(response => {
        const msgBox = document.getElementById('messageBox');
        msgBox.innerHTML = response;

        // Automatically hide message after 2 seconds
        setTimeout(() => {
            msgBox.innerHTML = '';
        }, 2000);

        // Clear input field
        document.getElementById('category_name').value = '';

        // Reload categories based on selected location
        const selectedId = document.getElementById('selectedLocationId').value;
        loadCategories(selectedId);
    });
});


</script>




<?php include('./include/footer.php'); ?>