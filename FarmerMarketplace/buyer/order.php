<?php

session_start();

include "../config/db.php";


/*
------------------------------------------------
CHECK BUYER LOGIN
------------------------------------------------
*/

if (!isset($_SESSION['buyer_id'])) {

    header("Location: login.php");
    exit();

}

$buyer_id = $_SESSION['buyer_id'];

$message = "";


/*
------------------------------------------------
GET PRODUCT ID
------------------------------------------------
*/

if (!isset($_GET['product_id']) && !isset($_POST['product_id'])) {

    header("Location: products.php");
    exit();

}


if (isset($_POST['product_id'])) {

    $product_id = (int) $_POST['product_id'];

} else {

    $product_id = (int) $_GET['product_id'];

}


/*
------------------------------------------------
GET PRODUCT DETAILS
------------------------------------------------
*/

$sql = "SELECT
            product_id,
            farmer_id,
            product_name,
            category,
            quantity,
            unit,
            price_per_unit,
            description,
            product_image
        FROM products
        WHERE product_id = ?";


$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {

    die("Product query failed: " . mysqli_error($conn));

}


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $product_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);


if (mysqli_num_rows($result) != 1) {

    header("Location: products.php");
    exit();

}


$product = mysqli_fetch_assoc($result);


/*
------------------------------------------------
PLACE ORDER
------------------------------------------------
*/

if (isset($_POST['place_order'])) {

    $order_quantity = (float) $_POST['quantity'];

    $delivery_address = trim(
        $_POST['delivery_address']
    );


    /*
    --------------------------------------------
    VALIDATE QUANTITY
    --------------------------------------------
    */

    if ($order_quantity <= 0) {

        $message = "Please enter a valid quantity.";

    }

    elseif (
        $order_quantity >
        (float) $product['quantity']
    ) {

        $message =
            "Requested quantity is greater than available quantity.";

    }

    elseif (empty($delivery_address)) {

        $message =
            "Please enter your delivery address.";

    }

    else {


        /*
        --------------------------------------------
        CALCULATE PRICE
        --------------------------------------------
        */

        $price_per_unit =
            (float) $product['price_per_unit'];


        $subtotal =
            $order_quantity * $price_per_unit;


        $total_price = $subtotal;


        /*
        --------------------------------------------
        START TRANSACTION
        --------------------------------------------
        */

        mysqli_begin_transaction($conn);


        try {


            /*
            ----------------------------------------
            INSERT INTO ORDERS
            ----------------------------------------
            */

            $order_sql = "INSERT INTO orders
                          (
                              buyer_id,
                              total_price,
                              delivery_address,
                              order_status
                          )
                          VALUES (?, ?, ?, 'Pending')";


            $order_stmt = mysqli_prepare(
                $conn,
                $order_sql
            );


            if (!$order_stmt) {

                throw new Exception(
                    "Order statement failed: "
                    . mysqli_error($conn)
                );

            }


            mysqli_stmt_bind_param(
                $order_stmt,
                "ids",
                $buyer_id,
                $total_price,
                $delivery_address
            );


            if (!mysqli_stmt_execute($order_stmt)) {

                throw new Exception(
                    "Order could not be created."
                );

            }


            /*
            ----------------------------------------
            GET NEW ORDER ID
            ----------------------------------------
            */

            $order_id = mysqli_insert_id($conn);


            /*
            ----------------------------------------
            INSERT INTO ORDER_ITEMS
            ----------------------------------------
            
            Your actual columns are:

            order_item_id
            order_id
            product_id
            quantity
            price_per_unit
            subtotal

            ----------------------------------------
            */

            $item_sql = "INSERT INTO order_items
                         (
                             order_id,
                             product_id,
                             quantity,
                             price_per_unit,
                             subtotal
                         )
                         VALUES (?, ?, ?, ?, ?)";


            $item_stmt = mysqli_prepare(
                $conn,
                $item_sql
            );


            if (!$item_stmt) {

                throw new Exception(
                    "Order item statement failed: "
                    . mysqli_error($conn)
                );

            }


            mysqli_stmt_bind_param(
                $item_stmt,
                "iiddd",
                $order_id,
                $product_id,
                $order_quantity,
                $price_per_unit,
                $subtotal
            );


            if (!mysqli_stmt_execute($item_stmt)) {

                throw new Exception(
                    "Order item could not be created."
                );

            }


            /*
            ----------------------------------------
            REDUCE PRODUCT QUANTITY
            ----------------------------------------
            */

            $new_quantity =
                (float) $product['quantity']
                - $order_quantity;


            $update_sql = "UPDATE products
                           SET quantity = ?
                           WHERE product_id = ?";


            $update_stmt = mysqli_prepare(
                $conn,
                $update_sql
            );


            if (!$update_stmt) {

                throw new Exception(
                    "Product update statement failed: "
                    . mysqli_error($conn)
                );

            }


            mysqli_stmt_bind_param(
                $update_stmt,
                "di",
                $new_quantity,
                $product_id
            );


            if (!mysqli_stmt_execute($update_stmt)) {

                throw new Exception(
                    "Product quantity could not be updated."
                );

            }


            /*
            ----------------------------------------
            EVERYTHING SUCCESSFUL
            ----------------------------------------
            */

            mysqli_commit($conn);


            /*
            ----------------------------------------
            GO TO SUCCESS PAGE
            ----------------------------------------
            */

            header(
                "Location: order_success.php?order_id="
                . $order_id
            );

            exit();


        } catch (Exception $e) {


            /*
            ----------------------------------------
            SOMETHING FAILED
            ----------------------------------------
            */

            mysqli_rollback($conn);


            $message =
                "Order could not be placed. Please try again.";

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

    <title>Place Order</title>

</head>


<body>


    <h1>
        Place Your Order 🛒
    </h1>


    <a href="products.php">
        ← Back to Products
    </a>


    <hr>


    <?php if (!empty($message)) { ?>

        <p>

            <strong>
                <?php
                echo htmlspecialchars($message);
                ?>
            </strong>

        </p>

    <?php } ?>


    <!--
    ------------------------------------------------
    PRODUCT INFORMATION
    ------------------------------------------------
    -->

    <h2>

        <?php
        echo htmlspecialchars(
            $product['product_name']
        );
        ?>

    </h2>


    <?php if (!empty($product['product_image'])) { ?>

        <img
            src="../uploads/products/<?php
                echo htmlspecialchars(
                    $product['product_image']
                );
            ?>"
            alt="Product Image"
            width="250"
            height="180"
            style="object-fit: cover;"
        >

    <?php } ?>


    <p>

        <strong>Category:</strong>

        <?php
        echo htmlspecialchars(
            $product['category']
        );
        ?>

    </p>


    <p>

        <strong>Available Quantity:</strong>

        <?php
        echo htmlspecialchars(
            $product['quantity']
        );
        ?>

        <?php
        echo htmlspecialchars(
            $product['unit']
        );
        ?>

    </p>


    <p>

        <strong>Price:</strong>

        ₹<?php
        echo htmlspecialchars(
            $product['price_per_unit']
        );
        ?>

        per

        <?php
        echo htmlspecialchars(
            $product['unit']
        );
        ?>

    </p>


    <hr>


    <!--
    ------------------------------------------------
    ORDER FORM
    ------------------------------------------------
    -->

    <h2>
        Order Details
    </h2>


    <form method="POST">


        <input
            type="hidden"
            name="product_id"
            value="<?php
                echo (int) $product['product_id'];
            ?>"
        >


        <label>
            Quantity:
        </label>

        <br>

        <input
            type="number"
            name="quantity"
            step="0.01"
            min="0.01"
            max="<?php
                echo htmlspecialchars(
                    $product['quantity']
                );
            ?>"
            required
        >

        <?php
        echo htmlspecialchars(
            $product['unit']
        );
        ?>


        <br><br>


        <label>
            Delivery Address:
        </label>

        <br>

        <textarea
            name="delivery_address"
            rows="5"
            cols="45"
            placeholder="Enter your complete delivery address"
            required
        ></textarea>


        <br><br>


        <button
            type="submit"
            name="place_order"
        >
            🛒 Place Order
        </button>


    </form>


    <br>


    <a href="dashboard.php">
        Back to Dashboard
    </a>


</body>

</html>