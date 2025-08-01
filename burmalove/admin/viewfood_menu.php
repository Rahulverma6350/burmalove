<?php
include("include/conn.php");
include("include/header.php");

// Fetch all locations for dropdown
$locations = mysqli_query($conn, "SELECT * FROM location");
$selectedLocation = isset($_GET['filter_location']) ? $_GET['filter_location'] : '';

// SQL based on selected location
if (!empty($selectedLocation)) {
    $sql = "SELECT * FROM food_menu_list WHERE FIND_IN_SET('$selectedLocation', id_location) ORDER BY id_food_list DESC";
} else {
    $sql = "SELECT * FROM food_menu_list ORDER BY id_food_list DESC";
}

$result = mysqli_query($conn, $sql);
?>

<div class="container py-5">
    <h2 class="text-center mb-4">🍽️ Food Menu List</h2>

    <!-- Filter Dropdown -->
    <form method="GET" class="mb-4">
        <div class="row">
            <div class="col-md-4 offset-md-4">
                <select name="filter_location" class="form-select" onchange="this.form.submit()">
                    <option value="">🔍 Filter by Location</option>
                    <?php while ($loc = mysqli_fetch_assoc($locations)): ?>
                        <option value="<?= $loc['id_location'] ?>" <?= $selectedLocation == $loc['id_location'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($loc['location_name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>
    </form>

    <!-- Show selected location -->
    <?php
    if (!empty($selectedLocation)) {
        $getLocName = mysqli_query($conn, "SELECT location_name FROM location WHERE id_location = '$selectedLocation'");
        if ($getLocName && mysqli_num_rows($getLocName) > 0) {
            $locName = mysqli_fetch_assoc($getLocName)['location_name'];
            echo "<p class='text-center fw-bold text-success'>📍 Showing food for: <u>" . htmlspecialchars($locName) . "</u></p>";
        }
    }
    ?>

    <!-- Table -->
    <div class="table-responsive shadow rounded-4 bg-white p-3">
        <table class="table table-hover table-bordered align-middle text-center" id="myTable">
            <thead class="table-dark">
                <tr>
                    <th>#ID</th>
                    <th>Image</th>
                    <th>Food Name</th>
                    <th>Price (₹)</th>
                    <th>Types</th>
                    <th>Locations</th> <!-- ✅ Always visible -->
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $row['id_food_list'] ?></td>
                            <td>
                                <img src="uploads/food/<?= htmlspecialchars($row['img']) ?>"
                                    alt="Food Image"
                                    width="80" height="60"
                                    style="object-fit:cover; border-radius:6px;">
                            </td>
                            <td><?= htmlspecialchars($row['food_name']) ?></td>
                            <td>₹<?= number_format($row['price']) ?></td>

                            <td>
                                <?php
                                $types = isset($row['meal_typ']) ? explode(",", $row['meal_typ']) : [];
                                foreach ($types as $type) {
                                    echo "<span class='badge bg-success me-1'>" . htmlspecialchars($type) . "</span>";
                                }
                                ?>
                            </td>

                            <td>
                                <?php
                                $location_ids = isset($row['id_location']) ? explode(",", $row['id_location']) : [];
                                foreach ($location_ids as $locId) {
                                    $locQuery = mysqli_query($conn, "SELECT location_name FROM location WHERE id_location = '$locId'");
                                    if ($locData = mysqli_fetch_assoc($locQuery)) {
                                        echo "<span class='badge bg-info me-1'>" . htmlspecialchars($locData['location_name']) . "</span>";
                                    }
                                }
                                ?>
                            </td>

                            <td>
                                <?php
                                $categoryId = $row['category_name'];
                                if (!empty($categoryId)) {
                                    $catQuery = mysqli_query($conn, "SELECT category_name FROM category WHERE id = '$categoryId'");
                                    if ($catQuery && mysqli_num_rows($catQuery) > 0) {
                                        $catData = mysqli_fetch_assoc($catQuery);
                                        echo "<span class='badge bg-secondary'>" . htmlspecialchars($catData['category_name']) . "</span>";
                                    } else {
                                        echo "<span class='text-muted small'>N/A</span>";
                                    }
                                } else {
                                    echo "<span class='text-muted small'>Not set</span>";
                                }
                                ?>
                            </td>

                            <td>
                                <div class="d-inline-flex gap-1">
                                    <a href="editfood_menu.php?id=<?= $row['id_food_list'] ?>" class="btn btn-sm btn-primary">✏️ Edit</a>
                                    <a href="deletefood_menu.php?id=<?= $row['id_food_list'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this item?')">🗑️ Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8">No food items found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include("include/footer.php"); ?>
