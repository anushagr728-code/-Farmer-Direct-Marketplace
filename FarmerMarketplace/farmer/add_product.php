<?php

session_start();

include "../config/db.php";

/*
------------------------------------------------
CHECK IF FARMER IS LOGGED IN
------------------------------------------------
*/

if (!isset($_SESSION['farmer_id'])) {

    header("Location: login.php");
    exit();

}

$farmer_id = $_SESSION['farmer_id'];

$message = "";
$message_type = "";

/*
------------------------------------------------
WHEN FARMER CLICKS ADD PRODUCT
------------------------------------------------
*/

if (isset($_POST['add_product'])) {

    $product_name = trim($_POST['product_name']);
    $category = trim($_POST['category']);
    $quantity = $_POST['quantity'];
    $unit = trim($_POST['unit']);
    $price_per_unit = $_POST['price_per_unit'];
    $description = trim($_POST['description']);

    $product_image = NULL;

    /*
    ------------------------------------------------
    BASIC VALIDATION
    ------------------------------------------------
    */

    if (
        $product_name == "" ||
        $category == "" ||
        $unit == "" ||
        !is_numeric($quantity) ||
        !is_numeric($price_per_unit) ||
        $quantity <= 0 ||
        $price_per_unit <= 0
    ) {

        $message = "Please enter valid product details.";
        $message_type = "error";

    }

    /*
    ------------------------------------------------
    PRODUCT IMAGE UPLOAD
    ------------------------------------------------
    */

    if ($message_type != "error" && isset($_FILES['product_image'])) {

        if ($_FILES['product_image']['error'] == UPLOAD_ERR_OK) {

            $upload_dir = "../uploads/products/";

            // Create folder if it doesn't exist

            if (!is_dir($upload_dir)) {

                mkdir($upload_dir, 0777, true);

            }

            $file_name = $_FILES['product_image']['name'];
            $file_tmp = $_FILES['product_image']['tmp_name'];
            $file_size = $_FILES['product_image']['size'];

            $file_extension = strtolower(
                pathinfo($file_name, PATHINFO_EXTENSION)
            );

            /*
            Allowed image formats
            */

            $allowed_extensions = array(
                "jpg",
                "jpeg",
                "png",
                "webp"
            );

            $allowed_mime_types = array(
                "image/jpeg",
                "image/png",
                "image/webp"
            );

            /*
            Check image size
            */

            if ($file_size > 5 * 1024 * 1024) {

                $message = "Product image must be less than 5 MB.";
                $message_type = "error";

            }

            /*
            Check image extension
            */

            elseif (!in_array($file_extension, $allowed_extensions)) {

                $message = "Only JPG, JPEG, PNG and WEBP images are allowed.";
                $message_type = "error";

            }

            /*
            Check actual image content
            */

            else {

                $image_info = getimagesize($file_tmp);

                if (
                    $image_info === false ||
                    !in_array($image_info['mime'], $allowed_mime_types)
                ) {

                    $message = "Please upload a valid image.";
                    $message_type = "error";

                }

                else {

                    /*
                    Create unique filename
                    */

                    $new_file_name =
                        time() . "_" . uniqid() . "." . $file_extension;

                    $destination = $upload_dir . $new_file_name;

                    if (move_uploaded_file($file_tmp, $destination)) {

                        $product_image = $new_file_name;

                    }

                    else {

                        $message = "Failed to upload product image.";
                        $message_type = "error";

                    }

                }

            }

        }

        elseif ($_FILES['product_image']['error'] != UPLOAD_ERR_NO_FILE) {

            $message = "Product image upload error. Please try again.";
            $message_type = "error";

        }

    }

    /*
    ------------------------------------------------
    INSERT PRODUCT INTO DATABASE
    ------------------------------------------------
    */

    if ($message_type != "error") {

        $sql = "INSERT INTO products
                (
                    farmer_id,
                    product_name,
                    category,
                    quantity,
                    unit,
                    price_per_unit,
                    description,
                    product_image
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "issdsdss",
                $farmer_id,
                $product_name,
                $category,
                $quantity,
                $unit,
                $price_per_unit,
                $description,
                $product_image
            );

            if (mysqli_stmt_execute($stmt)) {

                $message = "Product added successfully!";
                $message_type = "success";

            }

            else {

                /*
                Remove uploaded image if database insertion fails
                */

                if ($product_image != NULL) {

                    $uploaded_file =
                        "../uploads/products/" . $product_image;

                    if (file_exists($uploaded_file)) {

                        unlink($uploaded_file);

                    }

                }

                $message = "Failed to add product: " .
                           mysqli_stmt_error($stmt);

                $message_type = "error";

            }

            mysqli_stmt_close($stmt);

        }

        else {

            $message = "Database query error: " . mysqli_error($conn);
            $message_type = "error";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Add Product | Farmer Marketplace</title>

</head>

<body>

    <h1>Add Vegetable / Product 🌾</h1>

    <!-- DISPLAY MESSAGE -->

    <?php if ($message != "") { ?>

        <p style="<?php
            echo ($message_type == "success")
                ? 'color:green;'
                : 'color:red;';
        ?>">

            <?php
            echo htmlspecialchars($message);
            ?>

        </p>

    <?php } ?>


    <!-- PRODUCT FORM -->

    <form
        method="POST"
        enctype="multipart/form-data"
    >

        <label>Product Name:</label>

        <br>

        <input
            type="text"
            name="product_name"
            placeholder="Example: Tomato"
            required
        >

        <br><br>


        <label>Category:</label>

        <br>

        <input
            type="text"
            name="category"
            placeholder="Example: Vegetable"
            required
        >

        <br><br>


        <label>Quantity:</label>

        <br>

        <input
            type="number"
            name="quantity"
            step="0.01"
            min="0.01"
            placeholder="Example: 50"
            required
        >

        <br><br>


        <label>Unit:</label>

        <br>

        <select name="unit" required>

            <option value="">Select Unit</option>

            <option value="kg">Kilogram (kg)</option>

            <option value="quintal">Quintal</option>

            <option value="ton">Ton</option>

            <option value="piece">Piece</option>

        </select>

        <br><br>


        <label>Price Per Unit:</label>

        <br>

        <input
            type="number"
            name="price_per_unit"
            step="0.01"
            min="0.01"
            placeholder="Example: 40"
            required
        >

        <br><br>


        <label>Description:</label>

        <br>

        <textarea
            name="description"
            rows="5"
            cols="40"
            placeholder="Enter product details..."
        ></textarea>

        <br><br>


        <label>Product Image:</label>

        <br>

        <input
            type="file"
            name="product_image"
            accept=".jpg,.jpeg,.png,.webp"
        >

        <br><br>


        <button
            type="submit"
            name="add_product"
        >

            Add Product

        </button>

    </form>


    <br>

    <a href="dashboard.php">
        ← Back to Dashboard
    </a>

</body>

</html>