<?php

session_start();

include "../config/db.php";


/*
------------------------------------------------
CHECK BUYER LOGIN
------------------------------------------------
*/

if (!isset($_SESSION["buyer_id"])) {

    header("Location: login.php");
    exit();

}


$buyer_id = $_SESSION["buyer_id"];


/*
------------------------------------------------
GET BUYER ORDERS
------------------------------------------------

We join:

orders
   ↓
order_items
   ↓
products

Why?

orders gives us the order information.

order_items gives us quantity and price.

products gives us the product name.
------------------------------------------------
*/

$sql = "SELECT
            orders.order_id,
            orders.total_price,
            orders.delivery_address,
            orders.order_status,
            orders.ordered_at,

            order_items.quantity,
            order_items.price_per_unit,
            order_items.subtotal,

            products.product_name,
            products.unit

        FROM orders

        INNER JOIN order_items
        ON orders.order_id = order_items.order_id

        INNER JOIN products
        ON order_items.product_id = products.product_id

        WHERE orders.buyer_id = ?

        ORDER BY orders.order_id DESC";


$stmt = mysqli_prepare($conn, $sql);


if (!$stmt) {

    die(
        "Order query failed: "
        . mysqli_error($conn)
    );

}


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $buyer_id
);


mysqli_stmt_execute($stmt);


$result = mysqli_stmt_get_result($stmt);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>My Orders | Farmer Marketplace</title>

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>


<body>


<header class="navbar">

    <div class="logo">
        🌱 Farmer<span>Marketplace</span>
    </div>


    <div class="nav-buttons">

        <a href="dashboard.php"
           class="nav-register">

            Dashboard

        </a>


        <a href="logout.php"
           class="nav-register">

            Logout

        </a>

    </div>

</header>



<section class="section">


    <div class="section-heading">

        <span class="mini-title">
            MY ORDERS
        </span>


        <h2>
            Your Orders 📦
        </h2>


        <p>
            View and track the products you have ordered.
        </p>

    </div>



    <?php if (mysqli_num_rows($result) > 0) { ?>


        <?php while ($order = mysqli_fetch_assoc($result)) { ?>


            <div
                class="feature-card"
                style="margin-bottom: 25px;"
            >


                <h3>

                    Order #

                    <?php
                    echo htmlspecialchars(
                        $order["order_id"]
                    );
                    ?>

                </h3>



                <p>

                    <strong>Product:</strong>

                    <?php
                    echo htmlspecialchars(
                        $order["product_name"]
                    );
                    ?>

                </p>



                <p>

                    <strong>Quantity:</strong>

                    <?php
                    echo htmlspecialchars(
                        $order["quantity"]
                    );
                    ?>

                    <?php
                    echo htmlspecialchars(
                        $order["unit"]
                    );
                    ?>

                </p>



                <p>

                    <strong>Price per unit:</strong>

                    ₹<?php
                    echo htmlspecialchars(
                        $order["price_per_unit"]
                    );
                    ?>

                </p>



                <p>

                    <strong>Subtotal:</strong>

                    ₹<?php
                    echo htmlspecialchars(
                        $order["subtotal"]
                    );
                    ?>

                </p>



                <p>

                    <strong>Total Amount:</strong>

                    ₹<?php
                    echo htmlspecialchars(
                        $order["total_price"]
                    );
                    ?>

                </p>



                <p>

                    <strong>Status:</strong>

                    <?php
                    echo htmlspecialchars(
                        $order["order_status"]
                    );
                    ?>

                </p>



                <p>

                    <strong>Delivery Address:</strong>

                    <?php
                    echo htmlspecialchars(
                        $order["delivery_address"]
                    );
                    ?>

                </p>



                <p>

                    <strong>Ordered At:</strong>

                    <?php
                    echo htmlspecialchars(
                        $order["ordered_at"]
                    );
                    ?>

                </p>


            </div>


        <?php } ?>


    <?php } else { ?>


        <div class="feature-card">

            <h3>
                No Orders Yet
            </h3>

            <p>
                You have not placed any orders yet.
            </p>

        </div>


    <?php } ?>


</section>


</body>

</html>