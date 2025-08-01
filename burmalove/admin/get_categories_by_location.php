<?php
include('./include/conn.php');

if (isset($_POST['location_id'])) {
    $locationId = $_POST['location_id'];

    // Debug line to verify input
    // echo "Location ID: " . $locationId;

    $catQuery = "SELECT * FROM category WHERE id_location = '$locationId'";
    $catResult = mysqli_query($conn, $catQuery);

    if (mysqli_num_rows($catResult) > 0) {
        while ($cat = mysqli_fetch_assoc($catResult)) {
            echo '<li class="mb-2">
                <label class="form-check-label d-flex align-items-center">
                    <input type="radio" class="form-check-input me-2" name="category" value="' . $cat['id'] . '">
                    ' . htmlspecialchars($cat['category_name']) . '
                </label>
            </li>';
        }
    } else {
        echo '<li class="text-muted small">No categories found for this location.</li>';
    }
} else {
    echo '<li class="text-danger">Location ID not set!</li>';
}
