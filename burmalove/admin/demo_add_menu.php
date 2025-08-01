<?php

include('./include/header.php');
include('./include/conn.php');

// Fetch categories and locations
$categories = mysqli_query($conn, "SELECT * FROM food_menu");
// $locations = mysqli_query($conn, "SELECT * FROM locations");

// Handle form
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_menu = $_POST['id_menu'];
    $id_location = $_POST['id_location'];
    $item_name = $_POST['item_name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    $insert = "INSERT INTO food_menu_list (id_menu, id_location, item_name, price, description)
               VALUES ('$id_menu', '$id_location', '$item_name', '$price', '$description')";
    mysqli_query($conn, $insert);
    echo "✅ Menu item added!";
}
?>

<form method="POST">
    <label>Branch Location:</label>
    <select name="id_location" required>
        <option value="">--Select--</option>
        <?php while($loc = mysqli_fetch_assoc($locations)) { ?>
            <option value="<?= $loc['id'] ?>"><?= $loc['name'] ?></option>
        <?php } ?>
    </select><br><br>

    <label>Category:</label>
    <select name="id_menu" required>
        <option value="">--Select--</option>
        <?php while($cat = mysqli_fetch_assoc($categories)) { ?>
            <option value="<?= $cat['id'] ?>"><?= $cat['category_name'] ?></option>
        <?php } ?>
    </select><br><br>

    <label>Item Name:</label>
    <input type="text" name="item_name" required><br><br>

    <label>Price:</label>
    <input type="text" name="price" required><br><br>

    <label>Description:</label>
    <textarea name="description"></textarea><br><br>

    <button type="submit">➕ Add Menu Item</button>
</form>




<?php
include('./include/footer.php');