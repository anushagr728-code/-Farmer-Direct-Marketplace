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


/*
------------------------------------------------
CHECK ORDER ID
------------------------------------------------
*/

if (!isset($_GET['order_id'])) {

    header("Location: products.php");
    exit();

}

$order_id = (int) $_GET['order_id'];


/*
------------------------------------------------
GET ORDER DETAILS
------------------------------------------------
*/

$sql = "SELECT
            order_id,
            buyer_id,
            total_price,
            delivery_address,
            order_status,
            ordered_at
        FROM orders
        WHERE order_id = ?
        AND buyer_id = ?";


$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {

    die("Order query failed.");

}


mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $order_id,
    $buyer_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);


if (mysqli_num_rows($result) != 1) {

    header("Location: products.php");
    exit();

}


$order = mysqli_fetch_assoc($result);


/*
------------------------------------------------
GET ORDER ITEM DETAILS
------------------------------------------------
*/

$item_sql = "SELECT
                order_items.quantity,
                order_items.price_per_unit,
                order_items.subtotal,
                products.product_name,
                products.unit
             FROM order_items
             INNER JOIN products
             ON order_items.product_id = products.product_id
             WHERE order_items.order_id = ?";


$item_stmt = mysqli_prepare(
    $conn,
    $item_sql
);

if (!$item_stmt) {

    die("Order item query failed.");

}


mysqli_stmt_bind_param(
    $item_stmt,
    "i",
    $order_id
);

mysqli_stmt_execute($item_stmt);

$item_result = mysqli_stmt_get_result($item_stmt);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Order Successful</title>

</head>


<body>


    <h1>
        🎉 Order Placed Successfully!
    </h1>


    <p>
        Thank you for your order.
    </p>


    <hr>


    <h2>
        Order Details
    </h2>


    <p>

        <strong>Order ID:</strong>

        <?php
        echo htmlspecialchars(
            $order['order_id']
        );
        ?>

    </p>


    <p>

        <strong>Status:</strong>

        <?php
        echo htmlspecialchars(
            $order['order_status']
        );
        ?>

    </p>


    <p>

        <strong>Order Date:</strong>

        <?php
        echo htmlspecialchars(
            $order['ordered_at']
        );
        ?>

    </p>


    <hr>


    <h2>
        Ordered Product
    </h2>


    <?php while ($item = mysqli_fetch_assoc($item_result)) { ?>


        <p>

            <strong>Product:</strong>

            <?php
            echo htmlspecialchars(
                $item['product_name']
            );
            ?>

        </p>


        <p>

            <strong>Quantity:</strong>

            <?php
            echo htmlspecialchars(
                $item['quantity']
            );
            ?>

            <?php
            echo htmlspecialchars(
                $item['unit']
            );
            ?>

        </p>


        <p>

            <strong>Price per unit:</strong>

            ₹<?php
            echo htmlspecialchars(
                $item['price_per_unit']
            );
            ?>

        </p>


        <p>

            <strong>Subtotal:</strong>

            ₹<?php
            echo htmlspecialchars(
                $item['subtotal']
            );
            ?>

        </p>


    <?php } ?>


    <hr>


    <h2>

        Total Amount:

        ₹<?php
        echo htmlspecialchars(
            $order['total_price']
        );
        ?>

    </h2>


    <h3>
        Delivery Address
    </h3>


    <p>

        <?php
        echo nl2br(
            htmlspecialchars(
                $order['delivery_address']
            )
        );
        ?>

    </p>


    <hr>


    <br>


    <a href="products.php">
        Continue Shopping
    </a>


    <br><br>


    <a href="dashboard.php">
        Go to Buyer Dashboard
    </a>


    <br><br>


    <a href="logout.php">
        Logout
    </a>


</body>

</html>