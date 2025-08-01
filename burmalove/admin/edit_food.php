<?php
include("include/conn.php");
include("include/header.php");

$id = (int)$_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM food_menu_list WHERE id_food = $id"));

if (isset($_POST['submitBtn'])) {
    $category = $_POST['category'];
    $food_name = $_POST['food_name'];
    $food_title = $_POST['food_title'];
    $price = $_POST['price'];

    // Use old image as default
    $imgName = $_POST['old_img'];

    // If new image uploaded, replace old one
    if (!empty($_FILES['img']['name'])) {
        $imgName = $_FILES['img']['name'];
        $tmpPath = $_FILES['img']['tmp_name'];

        $uploadDir = 'uploads/food/';
        move_uploaded_file($tmpPath, $uploadDir . $imgName);
    }

    // Update query
    $update = "UPDATE food_menu_list SET 
                category = '$category', 
                food_name = '$food_name', 
                food_title = '$food_title', 
                price = '$price', 
                img = '$imgName' 
               WHERE id_food = $id";

    $res = mysqli_query($conn, $update);

    if ($res) {
        echo "<script>alert('Updated successfully'); window.location.href='viewfood_menu.php';</script>";
    } else {
        echo "<script>alert('Update failed');</script>";
    }
}

?>

<style>
    .video-form {
        background: #fff;
        padding: 32px;
        border-radius: 12px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.08);
        max-width: 600px;
        margin: auto;
    }

    .video-form .floating-label-group {
        position: relative;
        margin-bottom: 24px;
    }

    .video-form .floating-label-group input {
        width: 100%;
        padding: 14px 12px;
        font-size: 16px;
        border-radius: 8px;
        border: 1px solid #ccc;
        background: #fff;
        transition: 0.3s ease all;
    }

    .video-form .floating-label-group label {
        position: absolute;
        top: 50%;
        left: 12px;
        transform: translateY(-50%);
        background-color: white;
        padding: 0 4px;
        color: #888;
        font-size: 16px;
        transition: 0.3s ease all;
        pointer-events: none;
    }

    .video-form .floating-label-group input:focus+label,
    .video-form .floating-label-group input:not(:placeholder-shown)+label {
        top: -10px;
        left: 8px;
        font-size: 13px;
        color: #007bff;
    }

    .video-form button.submit {
        background: linear-gradient(to right, #28a745, #218838);
        color: #fff;
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 14px rgba(40, 167, 69, 0.2);
    }

    .video-form button.submit:hover {
        background: linear-gradient(to right, #218838, #1e7e34);
        transform: translateY(-2px);
    }
</style>

<div class="container-fluid px-3 px-md-5 py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-8">
            <div class="video-form-wrapper shadow rounded-4 p-4 p-md-5 bg-white">

                <form method="post" enctype="multipart/form-data" class="video-form">

                    <!-- Heading -->
                    <div class="section_tittle mb-4 text-center">
                        <h2>✏️ Edit Food Item</h2>
                    </div>

                    <!-- Category Dropdown -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">🍽️ Select Category</label>
                        <select class="form-select" name="category" required>
                            <option value="">-- Select Category --</option>
                            <?php
                            $cats = ['Special', 'Breakfast', 'Lunch', 'Dinner', 'Snacks'];
                            foreach ($cats as $cat) {
                                $selected = ($cat == $data['category']) ? "selected" : "";
                                echo "<option value='$cat' $selected>$cat</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Image Upload -->
                    <div class="mb-4">
                        <label for="img" class="form-label fw-semibold">📷 Upload New Image</label>
                        <input type="file" name="img" id="img" class="form-control"> <!-- ✅ Correct name -->

                        <!-- ✅ Hidden field to store old image name -->
                        <input type="hidden" name="old_img" value="<?= htmlspecialchars($data['img']) ?>">

                        <?php if (!empty($data['img'])): ?>
                            <div class="mt-3">
                                <label class="form-label d-block">📸 Current Image:</label>
                                <img src="uploads/food/<?= htmlspecialchars($data['img']) ?>" alt="Food Image" style="max-width: 200px; border-radius: 8px;">
                            </div>
                        <?php endif; ?>
                    </div>



                    <!-- Food Name -->
                    <div class="floating-label-group">
                        <input type="text" name="food_name" value="<?= htmlspecialchars($data['food_name']) ?>" class="form-control" placeholder=" " required>
                        <label>Food Name</label>
                    </div>

                    <!-- Food Title / Description -->
                    <div class="floating-label-group">
                        <input type="text" name="food_title" value="<?= htmlspecialchars($data['food_title']) ?>" class="form-control" placeholder=" " required>
                        <label>Food Title / Description</label>
                    </div>

                    <!-- Price -->
                    <div class="floating-label-group">
                        <input type="number" name="price" value="<?= htmlspecialchars($data['price']) ?>" class="form-control" placeholder=" " required>
                        <label>Price (₹)</label>
                    </div>

                    <!-- Submit Button -->
                    <div class="text-start mt-4">
                        <button type="submit" name="submitBtn" class="submit w-100">✅ Update Food</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<?php include("include/footer.php"); ?>