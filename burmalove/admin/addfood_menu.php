<?php
include('./include/header.php');
include('./include/conn.php');

if (isset($_POST['submitBtn'])) {
    $food_name   = $_POST['food_name'];
    $food_title  = $_POST['food_title'];
    $type        = mysqli_real_escape_string($conn, $_POST['types'] ?? '');
    $price       = $_POST['price'];
    $locations   = $_POST['id_location'];
    $category_id = mysqli_real_escape_string($conn, $_POST['category'] ?? '');

    // Validate required fields
    if (empty($food_name) || empty($price) || empty($locations) || empty($category_id)) {
        echo "<script>alert('❗ All fields are required');</script>";
        return;
    }

    // Image Upload
    $imgName = $_FILES['img']['name'];
    $tmpPath = $_FILES['img']['tmp_name'];
    $uploadDir = 'uploads/food/';

    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $imgPath = $uploadDir . basename($imgName);

    if (move_uploaded_file($tmpPath, $imgPath)) {
        $query = "INSERT INTO food_menu_list 
        (`img`, `food_name`, `food_title`, `price`, `meal_typ`, `id_location`, `category_name`)
        VALUES 
        ('$imgName', '$food_name', '$food_title', '$price', '$type', '$locations', '$category_id')";

        if (mysqli_query($conn, $query)) {
            echo "<script>alert('✅ Food item added'); window.location.href='viewfood_menu.php';</script>";
        } else {
            echo "<script>alert('❌ Insert failed: " . mysqli_error($conn) . "');</script>";
        }
    } else {
        echo "<script>alert('❌ Image upload failed');</script>";
    }
}

?>

<div class="container my-5">
    <form method="post" enctype="multipart/form-data" class="row g-4">

        <!-- Locations -->
        <div class="col-md-3">
            <h5 class="text-center">📍 Select Location</h5>
            <input type="hidden" name="id_location" id="selectedLocation">
            <div class="border rounded p-3" style="max-height: 400px; overflow-y: auto;">
                <?php
                $locQuery = "SELECT * FROM location";
                $locResult = mysqli_query($conn, $locQuery);
                while ($loc = mysqli_fetch_assoc($locResult)):
                ?>
                    <div class="card mb-2 location-card" style="cursor:pointer;" data-location-id="<?= $loc['id_location'] ?>">
                        <div class="card-body p-2 text-center">
                            <?= htmlspecialchars($loc['location_name']) ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>

        <!-- Categories -->
        <div class="col-md-3">
            <h5 class="text-center">🕒 Available Categories</h5>
            <input type="hidden" name="category" id="selectedCategory">
            <ul class="list-group" id="categoryContainer" style="max-height: 400px; overflow-y: auto;">
                <!-- Loaded via AJAX -->
            </ul>
        </div>

        <!-- Food Form -->
        <div class="col-md-6">
            <h5 class="text-center">🍱 Add Food Details</h5>

            <div class="mb-3">
                <label class="form-label">Food Name</label>
                <input type="text" name="food_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Food Title</label>
                <input type="text" name="food_title" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Price (₹)</label>
                <input type="number" name="price" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label d-block">🍽 Type</label>
                <input type="radio" name="types" value="veg" required> Veg
                <input type="radio" name="types" value="nonveg" class="ms-3"> Non-Veg
            </div>

            <div class="mb-3">
                <label class="form-label">📷 Upload Image</label>
                <input type="file" name="img" class="form-control">
            </div>

            <div>
                <button type="submit" name="submitBtn" class="btn btn-success w-100">🍛 Add Food</button>
            </div>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Handle location selection and category fetch
    $('.location-card').on('click', function() {
        let locationId = $(this).data('location-id');
        $('#selectedLocation').val(locationId);
        $('.location-card').removeClass('border-success');
        $(this).addClass('border-success');

        $.post('get_categories_by_location.php', { location_id: locationId }, function(data) {
            $('#categoryContainer').html(data);
            attachCategoryEvents(); // Rebind events after HTML update
        });
    });

    function attachCategoryEvents() {
        $('#categoryContainer li').on('click', function() {
            $('#categoryContainer li').removeClass('active');
            $(this).addClass('active');
            $('#selectedCategory').val($(this).data('category-name'));
        });
    }
</script>

<style>
    .location-card.active,
    .location-card.border-success {
        background-color: #d1e7dd !important;
        border: 2px solid #198754;
    }

    #categoryContainer li {
        cursor: pointer;
        padding: 8px 12px;
        border-bottom: 1px solid #ccc;
    }

    #categoryContainer li.active {
        background-color: #cfe2ff;
        font-weight: bold;
    }
</style>

<?php include('./include/footer.php'); ?>
