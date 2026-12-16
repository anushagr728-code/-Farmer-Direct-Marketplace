<?php

session_start();

include "../config/db.php";


/*
------------------------------------------------
CHECK FARMER LOGIN
------------------------------------------------
*/

if (!isset($_SESSION['farmer_id'])) {

    header("Location: login.php");
    exit();

}

$farmer_id = $_SESSION['farmer_id'];


/*
------------------------------------------------
ACCEPT / REJECT ORDER
------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $order_id = intval($_POST['order_id']);
    $new_status = $_POST['status'];


    // Only these statuses are allowed
    if (
        $new_status !== "Accepted" &&
        $new_status !== "Rejected"
    ) {

        die("Invalid order status.");

    }


    /*
    Make sure this order belongs to a product
    owned by the logged-in farmer.
    */

    $check_sql = "SELECT o.order_id

                  FROM orders o

                  INNER JOIN order_items oi
                      ON o.order_id = oi.order_id

                  INNER JOIN products p
                      ON oi.product_id = p.product_id

                  WHERE o.order_id = ?
                  AND p.farmer_id = ?
                  AND o.order_status = 'Pending'

                  LIMIT 1";


    $check_stmt = mysqli_prepare(
        $conn,
        $check_sql
    );


    mysqli_stmt_bind_param(
        $check_stmt,
        "ii",
        $order_id,
        $farmer_id
    );


    mysqli_stmt_execute($check_stmt);


    $check_result =
        mysqli_stmt_get_result($check_stmt);


    if (mysqli_num_rows($check_result) === 1) {


        /*
        Update the order status
        */

        $update_sql = "UPDATE orders
                       SET order_status = ?
                       WHERE order_id = ?";


        $update_stmt = mysqli_prepare(
            $conn,
            $update_sql
        );


        mysqli_stmt_bind_param(
            $update_stmt,
            "si",
            $new_status,
            $order_id
        );


        mysqli_stmt_execute($update_stmt);


        mysqli_stmt_close($update_stmt);

    }


    mysqli_stmt_close($check_stmt);


    /*
    Refresh the page
    */

    header("Location: orders.php");
    exit();

}


/*
------------------------------------------------
GET ORDERS FOR THIS FARMER'S PRODUCTS
------------------------------------------------
*/

$sql = "SELECT
            o.order_id,
            o.total_price,
            o.delivery_address,
            o.order_status,
            o.ordered_at,

            b.full_name AS buyer_name,
            b.email AS buyer_email,
            b.phone AS buyer_phone,

            p.product_name,
            p.product_image,

            oi.quantity,
            oi.price_per_unit,
            oi.subtotal

        FROM orders o

        INNER JOIN order_items oi
            ON o.order_id = oi.order_id

        INNER JOIN products p
            ON oi.product_id = p.product_id

        INNER JOIN buyers b
            ON o.buyer_id = b.buyer_id

        WHERE p.farmer_id = ?

        ORDER BY o.order_id DESC";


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
    $farmer_id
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


    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        body {

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            background: #f5f7f6;

            color: #26352c;

        }


        .navbar {

            height: 72px;

            background: white;

            border-bottom: 1px solid #e1e7e3;

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 0 7%;

        }


        .logo {

            font-size: 22px;

            font-weight: 700;

            color: #21613d;

        }


        .logo span {

            color: #303b34;

        }


        .back-btn {

            text-decoration: none;

            background: #21613d;

            color: white;

            padding: 10px 18px;

            border-radius: 7px;

            font-size: 14px;

            font-weight: 600;

        }


        .container {

            width: 86%;

            max-width: 1150px;

            margin: auto;

            padding: 45px 0 70px;

        }


        .page-label {

            color: #21613d;

            font-size: 12px;

            font-weight: 700;

            letter-spacing: 1.5px;

            margin-bottom: 8px;

        }


        .page-title {

            font-size: 34px;

            margin-bottom: 8px;

        }


        .page-description {

            color: #69766e;

            font-size: 15px;

            margin-bottom: 32px;

        }


        .order-card {

            background: white;

            border: 1px solid #e1e7e3;

            border-radius: 14px;

            margin-bottom: 24px;

            overflow: hidden;

        }


        .order-top {

            padding: 20px 24px;

            background: #fafcfb;

            border-bottom: 1px solid #e8ece9;

            display: flex;

            justify-content: space-between;

            align-items: center;

        }


        .order-id {

            font-size: 17px;

            font-weight: 700;

        }


        .order-date {

            color: #7a857e;

            font-size: 13px;

            margin-top: 4px;

        }


        .status {

            padding: 7px 13px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: 700;

        }


        .status-pending {

            background: #fff4d6;

            color: #8a6500;

        }


        .status-accepted {

            background: #e7f5eb;

            color: #21613d;

        }


        .status-rejected {

            background: #fdeaea;

            color: #a33a3a;

        }


        .status-completed {

            background: #e8eefb;

            color: #3b568f;

        }


        .order-body {

            padding: 25px;

        }


        .product-section {

            display: flex;

            gap: 22px;

            padding-bottom: 22px;

            border-bottom: 1px solid #edf0ee;

        }


        .product-image,
        .no-image {

            width: 130px;

            height: 110px;

            object-fit: cover;

            border-radius: 9px;

        }


        .no-image {

            background: #eef2ef;

            display: flex;

            align-items: center;

            justify-content: center;

            color: #7a857e;

            font-size: 12px;

        }


        .product-details {

            flex: 1;

        }


        .product-label {

            font-size: 11px;

            color: #21613d;

            text-transform: uppercase;

            letter-spacing: 1px;

            font-weight: 700;

            margin-bottom: 5px;

        }


        .product-name {

            font-size: 21px;

            margin-bottom: 12px;

        }


        .product-info {

            display: flex;

            gap: 28px;

            flex-wrap: wrap;

        }


        .info-item strong {

            display: block;

            font-size: 11px;

            color: #7a857e;

            text-transform: uppercase;

            margin-bottom: 4px;

        }


        .info-item span {

            font-size: 14px;

            font-weight: 600;

        }


        .subtotal {

            color: #21613d;

            font-size: 17px !important;

        }


        .details-grid {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 25px;

            padding-top: 22px;

        }


        .detail-box h4 {

            font-size: 14px;

            margin-bottom: 8px;

        }


        .detail-box p {

            color: #69766e;

            font-size: 13px;

            line-height: 1.7;

        }


        .total-box {

            margin-top: 22px;

            padding-top: 18px;

            border-top: 1px solid #edf0ee;

            display: flex;

            justify-content: flex-end;

            gap: 12px;

            align-items: center;

        }


        .total-label {

            color: #69766e;

            font-size: 14px;

        }


        .total-price {

            color: #21613d;

            font-size: 21px;

            font-weight: 700;

        }


        /* ACTION BUTTONS */

        .order-actions {

            margin-top: 22px;

            padding-top: 20px;

            border-top: 1px solid #edf0ee;

            display: flex;

            gap: 12px;

        }


        .action-btn {

            border: none;

            padding: 11px 20px;

            border-radius: 7px;

            font-size: 14px;

            font-weight: 700;

            cursor: pointer;

        }


        .accept-btn {

            background: #21613d;

            color: white;

        }


        .accept-btn:hover {

            background: #174a2e;

        }


        .reject-btn {

            background: #fdeaea;

            color: #a33a3a;

        }


        .reject-btn:hover {

            background: #f8d6d6;

        }


        .empty-orders {

            background: white;

            border: 1px solid #e1e7e3;

            border-radius: 14px;

            padding: 60px 25px;

            text-align: center;

        }


        .empty-icon {

            font-size: 42px;

            margin-bottom: 15px;

        }


        .empty-orders h2 {

            font-size: 21px;

            margin-bottom: 8px;

        }


        .empty-orders p {

            color: #718078;

            font-size: 14px;

        }


        @media (max-width: 700px) {

            .container {

                width: 90%;

            }


            .order-top {

                flex-direction: column;

                align-items: flex-start;

                gap: 15px;

            }


            .product-section {

                flex-direction: column;

            }


            .product-image,
            .no-image {

                width: 100%;

                height: 190px;

            }


            .details-grid {

                grid-template-columns: 1fr;

            }


            .order-actions {

                flex-direction: column;

            }


            .action-btn {

                width: 100%;

            }

        }

    </style>

</head>


<body>


<header class="navbar">

    <div class="logo">

        🌱 Farmer<span>Marketplace</span>

    </div>


    <a href="dashboard.php"
       class="back-btn">

        ← Dashboard

    </a>

</header>



<main class="container">


    <div class="page-label">

        FARMER ORDERS

    </div>


    <h1 class="page-title">

        My Orders

    </h1>


    <p class="page-description">

        View and manage orders placed by buyers
        for your products.

    </p>



    <?php if (mysqli_num_rows($result) > 0) { ?>


        <?php while (
            $order = mysqli_fetch_assoc($result)
        ) { ?>


            <div class="order-card">


                <div class="order-top">

                    <div>

                        <div class="order-id">

                            Order #

                            <?php
                            echo htmlspecialchars(
                                $order['order_id']
                            );
                            ?>

                        </div>


                        <div class="order-date">

                            <?php
                            echo htmlspecialchars(
                                $order['ordered_at']
                            );
                            ?>

                        </div>

                    </div>



                    <?php

                    $status_class =
                        "status-pending";


                    if (
                        $order['order_status']
                        === "Accepted"
                    ) {

                        $status_class =
                            "status-accepted";

                    } elseif (
                        $order['order_status']
                        === "Rejected"
                    ) {

                        $status_class =
                            "status-rejected";

                    } elseif (
                        $order['order_status']
                        === "Completed"
                    ) {

                        $status_class =
                            "status-completed";

                    }

                    ?>


                    <span class="status <?php
                        echo $status_class;
                    ?>">

                        <?php
                        echo htmlspecialchars(
                            $order['order_status']
                        );
                        ?>

                    </span>

                </div>



                <div class="order-body">


                    <div class="product-section">


                        <?php if (
                            !empty(
                                $order['product_image']
                            )
                        ) { ?>


                            <img
                                src="../uploads/products/<?php
                                    echo htmlspecialchars(
                                        $order[
                                            'product_image'
                                        ]
                                    );
                                ?>"
                                alt="<?php
                                    echo htmlspecialchars(
                                        $order[
                                            'product_name'
                                        ]
                                    );
                                ?>"
                                class="product-image"
                            >


                        <?php } else { ?>


                            <div class="no-image">

                                No product image

                            </div>


                        <?php } ?>



                        <div class="product-details">


                            <div class="product-label">

                                Your Product

                            </div>


                            <h2 class="product-name">

                                <?php
                                echo htmlspecialchars(
                                    $order['product_name']
                                );
                                ?>

                            </h2>


                            <div class="product-info">


                                <div class="info-item">

                                    <strong>
                                        Quantity
                                    </strong>

                                    <span>

                                        <?php
                                        echo htmlspecialchars(
                                            $order['quantity']
                                        );
                                        ?>

                                        kg

                                    </span>

                                </div>


                                <div class="info-item">

                                    <strong>
                                        Price / Unit
                                    </strong>

                                    <span>

                                        ₹<?php
                                        echo htmlspecialchars(
                                            $order[
                                                'price_per_unit'
                                            ]
                                        );
                                        ?>

                                    </span>

                                </div>


                                <div class="info-item">

                                    <strong>
                                        Subtotal
                                    </strong>

                                    <span class="subtotal">

                                        ₹<?php
                                        echo htmlspecialchars(
                                            $order['subtotal']
                                        );
                                        ?>

                                    </span>

                                </div>


                            </div>

                        </div>

                    </div>



                    <div class="details-grid">


                        <div class="detail-box">

                            <h4>
                                Buyer Information
                            </h4>

                            <p>

                                <strong>Name:</strong>

                                <?php
                                echo htmlspecialchars(
                                    $order['buyer_name']
                                );
                                ?>

                                <br>

                                <strong>Email:</strong>

                                <?php
                                echo htmlspecialchars(
                                    $order['buyer_email']
                                );
                                ?>

                                <br>

                                <strong>Phone:</strong>

                                <?php
                                echo htmlspecialchars(
                                    $order['buyer_phone']
                                );
                                ?>

                            </p>

                        </div>



                        <div class="detail-box">

                            <h4>
                                Delivery Address
                            </h4>

                            <p>

                                <?php
                                echo nl2br(
                                    htmlspecialchars(
                                        $order[
                                            'delivery_address'
                                        ]
                                    )
                                );
                                ?>

                            </p>

                        </div>


                    </div>



                    <div class="total-box">

                        <span class="total-label">

                            Order Total

                        </span>


                        <span class="total-price">

                            ₹<?php
                            echo htmlspecialchars(
                                $order['total_price']
                            );
                            ?>

                        </span>

                    </div>



                    <?php
                    if (
                        $order['order_status']
                        === "Pending"
                    ) {
                    ?>


                        <div class="order-actions">


                            <!-- ACCEPT -->

                            <form method="POST">

                                <input
                                    type="hidden"
                                    name="order_id"
                                    value="<?php
                                        echo $order[
                                            'order_id'
                                        ];
                                    ?>"
                                >


                                <input
                                    type="hidden"
                                    name="status"
                                    value="Accepted"
                                >


                                <button
                                    type="submit"
                                    class="action-btn accept-btn"
                                >

                                    ✅ Accept Order

                                </button>

                            </form>



                            <!-- REJECT -->

                            <form method="POST">

                                <input
                                    type="hidden"
                                    name="order_id"
                                    value="<?php
                                        echo $order[
                                            'order_id'
                                        ];
                                    ?>"
                                >


                                <input
                                    type="hidden"
                                    name="status"
                                    value="Rejected"
                                >


                                <button
                                    type="submit"
                                    class="action-btn reject-btn"
                                >

                                    ❌ Reject Order

                                </button>

                            </form>


                        </div>


                    <?php } ?>


                </div>

            </div>


        <?php } ?>


    <?php } else { ?>


        <div class="empty-orders">

            <div class="empty-icon">
                📦
            </div>

            <h2>
                No Orders Yet
            </h2>

            <p>

                Orders placed for your products
                will appear here.

            </p>

        </div>


    <?php } ?>


</main>


</body>

</html>