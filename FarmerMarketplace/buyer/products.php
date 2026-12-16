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


/*
------------------------------------------------
GET ALL AVAILABLE PRODUCTS
------------------------------------------------
*/

$sql = "SELECT
            products.product_id,
            products.product_name,
            products.category,
            products.quantity,
            products.unit,
            products.price_per_unit,
            products.description,
            products.product_image,
            products.created_at,
            farmers.full_name AS farmer_name,
            farmers.village,
            farmers.district,
            farmers.state
        FROM products
        INNER JOIN farmers
        ON products.farmer_id = farmers.farmer_id
        WHERE products.quantity > 0
        ORDER BY products.product_id DESC";


$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Available Products</title>

</head>


<body>


    <h1>
        Available Farm Products 🌾
    </h1>


    <p>
        Browse fresh products directly from farmers.
    </p>


    <a href="dashboard.php">
        ← Back to Buyer Dashboard
    </a>


    <hr>


    <?php if (mysqli_num_rows($result) > 0) { ?>


        <?php while ($product = mysqli_fetch_assoc($result)) { ?>


            <div
                style="
                    border: 1px solid #ccc;
                    padding: 20px;
                    margin-bottom: 20px;
                    width: 400px;
                "
            >


                <!--
                -----------------------------------------
                PRODUCT IMAGE
                -----------------------------------------
                -->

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

                <?php } else { ?>

                    <p>
                        No product image available.
                    </p>

                <?php } ?>


                <!--
                -----------------------------------------
                PRODUCT NAME
                -----------------------------------------
                -->

                <h2>

                    <?php
                    echo htmlspecialchars(
                        $product['product_name']
                    );
                    ?>

                </h2>


                <!--
                -----------------------------------------
                CATEGORY
                -----------------------------------------
                -->

                <p>

                    <strong>Category:</strong>

                    <?php
                    echo htmlspecialchars(
                        $product['category']
                    );
                    ?>

                </p>


                <!--
                -----------------------------------------
                QUANTITY
                -----------------------------------------
                -->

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


                <!--
                -----------------------------------------
                PRICE
                -----------------------------------------
                -->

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


                <!--
                -----------------------------------------
                DESCRIPTION
                -----------------------------------------
                -->

                <p>

                    <strong>Description:</strong>

                    <?php

                    if (!empty($product['description'])) {

                        echo htmlspecialchars(
                            $product['description']
                        );

                    } else {

                        echo "No description available.";

                    }

                    ?>

                </p>


                <!--
                -----------------------------------------
                FARMER INFORMATION
                -----------------------------------------
                -->

                <hr>


                <h3>
                    Farmer Information 👨‍🌾
                </h3>


                <p>

                    <strong>Farmer:</strong>

                    <?php
                    echo htmlspecialchars(
                        $product['farmer_name']
                    );
                    ?>

                </p>


                <p>

                    <strong>Village:</strong>

                    <?php
                    echo htmlspecialchars(
                        $product['village']
                    );
                    ?>

                </p>


                <p>

                    <strong>District:</strong>

                    <?php
                    echo htmlspecialchars(
                        $product['district']
                    );
                    ?>

                </p>


                <p>

                    <strong>State:</strong>

                    <?php
                    echo htmlspecialchars(
                        $product['state']
                    );
                    ?>

                </p>


                <!--
                -----------------------------------------
                ORDER BUTTON
                -----------------------------------------
                -->

                <br>


                <a href="order.php?product_id=<?php
                    echo (int) $product['product_id'];
                ?>">

                    <button type="button">
                        🛒 Order Now
                    </button>

                </a>


            </div>


        <?php } ?>


    <?php } else { ?>


        <p>
            No products are currently available.
        </p>


    <?php } ?>


    <hr>


    <a href="logout.php">
        Logout
    </a>


</body>

</html>