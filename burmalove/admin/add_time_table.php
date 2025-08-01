<?php
include("include/conn.php");

// Get selected location from URL
$id_location = isset($_GET['id_location']) ? $_GET['id_location'] : 0;

// Fetch time table data for that location
$query = "SELECT * FROM time_table WHERE id_location = '$id_location'";
$result = mysqli_query($conn, $query);

// Handle form submission
if (isset($_POST['save'])) {
    $day = isset($_POST['day_name']) ? $_POST['day_name'] : '';
    $open = isset($_POST['open_time']) ? $_POST['open_time'] : '';
    $close = isset($_POST['close_time']) ? $_POST['close_time'] : '';
    $loc_id = isset($_POST['location_id']) ? $_POST['location_id'] : 0;

    if ($day && $open && $close && $loc_id) {
        $insert = "INSERT INTO time_table (day_name, open_time, close_time, id_location) 
                   VALUES ('$day', '$open', '$close', '$loc_id')";
        mysqli_query($conn, $insert);
        // Refresh the page to show new data
        header("Location: add_time_table.php?id_location=" . $loc_id);
        exit;
    }
}

include("include/header.php");

?>

<div class="time-table-container">

    <!-- Form to Add New Time -->
    <form method="post">
        <select name="day_name" required>
            <option value="">Select Day</option>
            <option>Monday - Thursday</option>
            <option>Friday - Saturday</option>
            <option>Sunday</option>
        </select>

        <input type="time" name="open_time" required>
        <input type="time" name="close_time" required>

        <select name="location_id" required>
            <option value="">Select Location</option>
            <?php
            $locations = mysqli_query($conn, "SELECT * FROM location");
            while ($loc = mysqli_fetch_assoc($locations)) {
                $selected = ($loc['id_location'] == $id_location) ? 'selected' : '';
                echo "<option value='{$loc['id_location']}' $selected>{$loc['location_name']}</option>";
            }
            ?>
        </select>

        <button type="submit" name="save">Save</button>
    </form>

    <!-- Display Time Table for Selected Location -->
    <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <div class="time-table-list">
            <h3>Timings for Location ID: <?= htmlspecialchars($id_location) ?></h3>
            <ul>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <li>
                        <?= htmlspecialchars($row['day_name']) ?>:
                        <?= htmlspecialchars($row['open_time']) ?> -
                        <?= htmlspecialchars($row['close_time']) ?>
                    </li>
                <?php endwhile; ?>
            </ul>
        </div>
    <?php else: ?>
        <p>No timings available for this location.</p>
    <?php endif; ?>

</div>



<!-- Display Time Table for Selected Location -->
<?php if ($result && mysqli_num_rows($result) > 0): ?>
    <h3>Timings for Location ID: <?= htmlspecialchars($id_location) ?></h3>
    <ul>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <li>
                <?= htmlspecialchars($row['day_name']) ?>:
                <?= htmlspecialchars($row['open_time']) ?> -
                <?= htmlspecialchars($row['close_time']) ?>
            </li>
        <?php endwhile; ?>
    </ul>
<?php else: ?>
    <p>No timings available for this location.</p>
<?php endif; ?>

<?php include("include/footer.php"); ?>

<style>
    .time-table-container {
        max-width: 600px;
        margin: 30px auto;
        padding: 25px;
        background-color: #f8f9fa;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .time-table-container h3 {
        margin-bottom: 20px;
        text-align: center;
        font-weight: bold;
    }

    form select,
    form input[type="time"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 8px;
        border: 1px solid #ccc;
    }

    form button {
        width: 100%;
        background-color: #007bff;
        color: white;
        padding: 12px;
        font-weight: bold;
        border: none;
        border-radius: 8px;
        transition: background 0.3s ease;
    }

    form button:hover {
        background-color: #0056b3;
    }

    .time-table-list {
        background: white;
        padding: 15px;
        border-radius: 10px;
        margin-top: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .time-table-list li {
        padding: 8px 0;
        border-bottom: 1px solid #eee;
        font-size: 16px;
    }

    .time-table-list li:last-child {
        border-bottom: none;
    }
</style>
