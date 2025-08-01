<?php
include("include/conn.php");

$id = $_GET['id'] ?? 0;
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM food_menu_list WHERE id_food_list = $id"));

if (isset($_POST['updateBtn'])) {
    $food_name   = $_POST['food_name'];
    $food_title  = $_POST['food_title'];
    $price       = $_POST['price'];
    $type        = $_POST['types'] ?? '';
    $location_id = $_POST['id_location'];
    $category_id = $_POST['category'];

    // Handle image
    $imgName = $_FILES['img']['name'];
    $tmpPath = $_FILES['img']['tmp_name'];
    $uploadDir = 'uploads/food/';
    if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);

    if (!empty($imgName)) {
        $imgPath = $uploadDir . basename($imgName);
        move_uploaded_file($tmpPath, $imgPath);
    } else {
        $imgName = $data['img'];
    }

    $updateQuery = "UPDATE food_menu_list SET
        food_name='$food_name',
        food_title='$food_title',
        price='$price',
        meal_typ='$type',
        id_location='$location_id',
        category_name='$category_id',
        img='$imgName'
        WHERE id_food_list=$id";

    if (mysqli_query($conn, $updateQuery)) {
        echo "<script>alert('✅ Food item updated!'); window.location.href='viewfood_menu.php';</script>";
    } else {
        echo "❌ Error: " . mysqli_error($conn);
    }
}
?>

<?php include("include/header.php"); ?>

<div class="container my-5">
    <form method="post" enctype="multipart/form-data" class="row g-4">
        <!-- Location -->
        <div class="col-md-3">
            <h5 class="text-center">📍 Select Location</h5>
            <input type="hidden" name="id_location" id="selectedLocation" value="<?= $data['id_location'] ?>">
            <div class="border rounded p-3" style="max-height: 400px; overflow-y: auto;">
                <?php
                $locs = mysqli_query($conn, "SELECT * FROM location");
                while ($loc = mysqli_fetch_assoc($locs)):
                    $active = ($loc['id_location'] == $data['id_location']) ? 'border-success' : '';
                ?>
                    <div class="card mb-2 location-card <?= $active ?>" data-location-id="<?= $loc['id_location'] ?>">
                        <div class="card-body p-2 text-center"><?= htmlspecialchars($loc['location_name']) ?></div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>

        <!-- Categories -->
        <div class="col-md-3">
            <h5 class="text-center">🕒 Available Categories</h5>
            <!-- <input type="hidden" name="category" id="selectedCategory" value="<?= $data['category_name'] ?>"> -->
            <ul class="list-group" id="categoryContainer" style="max-height: 400px; overflow-y: auto;">
                <!-- loaded by JS -->
            </ul>
        </div>

        <!-- Food Form -->
        <div class="col-md-6">
            <h5 class="text-center">🍱 Edit Food Details</h5>

            <div class="mb-3">
                <label class="form-label">Food Name</label>
                <input type="text" name="food_name" value="<?= htmlspecialchars($data['food_name']) ?>" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Food Title</label>
                <input type="text" name="food_title" value="<?= htmlspecialchars($data['food_title']) ?>" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Price (₹)</label>
                <input type="number" name="price" value="<?= $data['price'] ?>" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">🍽 Type</label><br>
                <input type="radio" name="types" value="veg" <?= $data['meal_typ'] == 'veg' ? 'checked' : '' ?>> Veg
                <input type="radio" name="types" value="nonveg" <?= $data['meal_typ'] == 'nonveg' ? 'checked' : '' ?> class="ms-3"> Non-Veg
            </div>

            <div class="mb-3">
                <label class="form-label">📷 Upload Image</label>
                <input type="file" name="img" class="form-control">
                <small class="text-muted">Current: <?= htmlspecialchars($data['img']) ?></small>
            </div>

            <button type="submit" name="updateBtn" class="btn btn-warning w-100">🔁 Update Food</button>
        </div>
    </form>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function fetchCategories(locationId, selectedCatId = '') {
        $.post('get_categories_by_location.php', { location_id: locationId }, function(data) {
            $('#categoryContainer').html(data);
            $('#categoryContainer li').each(function() {
                if ($(this).data('category-name') == selectedCatId) {
                    $(this).addClass('active');
                }
            });
            attachCategoryEvents();
        });
    }

    function attachCategoryEvents() {
        $('#categoryContainer li').click(function() {
            $('#categoryContainer li').removeClass('active');
            $(this).addClass('active');
            $('#selectedCategory').val($(this).data('category-name'));
        });
    }

    $('.location-card').click(function() {
        let locationId = $(this).data('location-id');
        $('#selectedLocation').val(locationId);
        $('.location-card').removeClass('border-success');
        $(this).addClass('border-success');

        // clear category when location is changed
        $('#selectedCategory').val('');
        fetchCategories(locationId, '');
    });

    // On page load
    $(document).ready(function() {
        let currentLoc = $('#selectedLocation').val();
        let currentCat = $('#selectedCategory').val();
        fetchCategories(currentLoc, currentCat);
    });
</script>

<!-- Styles -->
<style>
    .location-card.border-success {
        background-color: #D1E7DD !important;
        border: 2px solid #198754;
    }
    #categoryContainer li {
        cursor: pointer;
        padding: 8px 12px;
        border-bottom: 1px solid #ccc;
    }
    #categoryContainer li.active {
        background-color: #CFE2FF;
        font-weight: bold;
    }
</style>

<?php include("include/footer.php"); ?>
