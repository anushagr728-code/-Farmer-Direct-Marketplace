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
GET FARMER INFORMATION
------------------------------------------------
*/

$sql = "SELECT
            farmer_id,
            full_name,
            email,
            phone,
            village,
            district,
            state,
            profile_image
        FROM farmers
        WHERE farmer_id = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Farmer query failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $farmer_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);


if (mysqli_num_rows($result) != 1) {

    session_unset();
    session_destroy();

    header("Location: login.php");
    exit();

}


$farmer = mysqli_fetch_assoc($result);


/*
------------------------------------------------
GET PRODUCTS BELONGING TO THIS FARMER
------------------------------------------------
*/

$product_sql = "SELECT
                    product_id,
                    product_name,
                    category,
                    quantity,
                    unit,
                    price_per_unit,
                    description,
                    product_image,
                    created_at
                FROM products
                WHERE farmer_id = ?
                ORDER BY product_id DESC";

$product_stmt = mysqli_prepare($conn, $product_sql);

if (!$product_stmt) {
    die("Product query failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $product_stmt,
    "i",
    $farmer_id
);

mysqli_stmt_execute($product_stmt);

$product_result = mysqli_stmt_get_result($product_stmt);

$product_count = mysqli_num_rows($product_result);

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Farmer Dashboard | Farmer Marketplace</title>


    <style>

        /* =========================================
           BASIC RESET
        ========================================= */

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

            line-height: 1.6;

        }


        a {
            text-decoration: none;
        }


        /* =========================================
           NAVBAR
        ========================================= */

        .navbar {

            width: 100%;

            height: 72px;

            background: #ffffff;

            border-bottom: 1px solid #e4e9e5;

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 0 7%;

            position: sticky;

            top: 0;

            z-index: 1000;

        }


        .logo {

            font-size: 22px;

            font-weight: 700;

            color: #21613d;

            letter-spacing: -0.4px;

        }


        .logo span {

            color: #303b34;

        }


        .logout-btn {

            display: inline-block;

            background: #21613d;

            color: #ffffff;

            padding: 10px 20px;

            border-radius: 7px;

            font-size: 14px;

            font-weight: 600;

            transition: 0.25s ease;

        }


        .logout-btn:hover {

            background: #174a2e;

            transform: translateY(-1px);

        }


        /* =========================================
           MAIN CONTAINER
        ========================================= */

        .container {

            width: 86%;

            max-width: 1200px;

            margin: auto;

            padding: 45px 0 70px;

        }


        /* =========================================
           WELCOME HEADER
        ========================================= */

        .welcome {

            margin-bottom: 30px;

        }


        .welcome-label {

            color: #21613d;

            font-size: 12px;

            font-weight: 700;

            letter-spacing: 1.5px;

            margin-bottom: 8px;

        }


        .welcome h1 {

            font-size: 34px;

            color: #1f2c24;

            margin-bottom: 7px;

        }


        .welcome h1 span {

            color: #21613d;

        }


        .welcome p {

            color: #69766e;

            font-size: 15px;

        }


        /* =========================================
           QUICK ACTIONS
        ========================================= */

        .actions {

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 20px;

            margin-bottom: 35px;

        }


        .action-card {

            background: #ffffff;

            border: 1px solid #e1e7e3;

            border-radius: 12px;

            padding: 25px;

            color: #26352c;

            transition: all 0.25s ease;

        }


        .action-card:hover {

            transform: translateY(-4px);

            border-color: #c8d8ce;

            box-shadow:
                0 10px 28px
                rgba(29, 61, 42, 0.08);

        }


        .action-icon {

            width: 46px;

            height: 46px;

            background: #edf5ef;

            border-radius: 9px;

            display: flex;

            align-items: center;

            justify-content: center;

            color: #21613d;

            font-size: 24px;

            font-weight: 500;

            margin-bottom: 16px;

        }


        .action-card h3 {

            font-size: 17px;

            margin-bottom: 5px;

            color: #26352c;

        }


        .action-card p {

            color: #718078;

            font-size: 13px;

        }


        /* =========================================
           PROFILE SECTION
        ========================================= */

        .profile-section {

            background: #ffffff;

            border: 1px solid #e1e7e3;

            border-radius: 14px;

            padding: 30px;

            margin-bottom: 40px;

        }


        .section-heading {

            font-size: 21px;

            color: #26352c;

            margin-bottom: 25px;

        }


        .profile-content {

            display: flex;

            align-items: center;

            gap: 30px;

        }


        .profile-image {

            width: 135px;

            height: 135px;

            object-fit: cover;

            border-radius: 50%;

            border: 4px solid #edf5ef;

        }


        .profile-placeholder {

            width: 135px;

            height: 135px;

            border-radius: 50%;

            background: #edf5ef;

            display: flex;

            align-items: center;

            justify-content: center;

            text-align: center;

            color: #718078;

            font-size: 13px;

            padding: 15px;

        }


        .profile-details {

            flex: 1;

            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 18px 45px;

        }


        .profile-item strong {

            display: block;

            color: #718078;

            font-size: 11px;

            text-transform: uppercase;

            letter-spacing: 0.7px;

            margin-bottom: 3px;

        }


        .profile-item span {

            color: #28362e;

            font-size: 14px;

            font-weight: 600;

        }


        /* =========================================
           PRODUCTS HEADER
        ========================================= */

        .products-header {

            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 22px;

        }


        .products-title {

            font-size: 24px;

            color: #26352c;

        }


        .product-count {

            font-size: 13px;

            font-weight: 400;

            color: #77827c;

            margin-left: 8px;

        }


        .add-product-btn {

            display: inline-block;

            background: #21613d;

            color: #ffffff;

            padding: 11px 18px;

            border-radius: 7px;

            font-size: 14px;

            font-weight: 600;

            transition: 0.25s ease;

        }


        .add-product-btn:hover {

            background: #174a2e;

            transform: translateY(-1px);

        }


        /* =========================================
           PRODUCT GRID
        ========================================= */

        .products-grid {

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 22px;

        }


        /* =========================================
           PRODUCT CARD
        ========================================= */

        .product-card {

            background: #ffffff;

            border: 1px solid #e1e7e3;

            border-radius: 12px;

            overflow: hidden;

            transition: all 0.25s ease;

        }


        .product-card:hover {

            transform: translateY(-4px);

            box-shadow:
                0 10px 28px
                rgba(29, 61, 42, 0.08);

        }


        .product-image {

            width: 100%;

            height: 200px;

            object-fit: cover;

            display: block;

        }


        .no-product-image {

            width: 100%;

            height: 200px;

            background: #eef2ef;

            display: flex;

            align-items: center;

            justify-content: center;

            color: #7a857e;

            font-size: 13px;

        }


        .product-content {

            padding: 20px;

        }


        .product-category {

            color: #21613d;

            font-size: 11px;

            font-weight: 700;

            text-transform: uppercase;

            letter-spacing: 0.8px;

            margin-bottom: 5px;

        }


        .product-name {

            font-size: 19px;

            color: #26352c;

            margin-bottom: 15px;

        }


        .product-info {

            border-top: 1px solid #edf0ee;

            padding-top: 13px;

        }


        .product-info p {

            font-size: 13px;

            color: #69756e;

            margin-bottom: 7px;

        }


        .product-info strong {

            color: #36443b;

        }


        .price {

            font-size: 18px !important;

            font-weight: 700;

            color: #21613d !important;

            margin-top: 10px;

        }


        .description {

            color: #737e77;

            font-size: 13px;

            line-height: 1.5;

            margin-top: 13px;

        }


        /* =========================================
           EMPTY PRODUCT STATE
        ========================================= */

        .empty-products {

            background: #ffffff;

            border: 1px solid #e1e7e3;

            border-radius: 12px;

            padding: 50px 25px;

            text-align: center;

        }


        .empty-products h3 {

            font-size: 19px;

            color: #26352c;

            margin-bottom: 8px;

        }


        .empty-products p {

            color: #718078;

            font-size: 14px;

            margin-bottom: 20px;

        }


        /* =========================================
           MOBILE RESPONSIVE
        ========================================= */

        @media (max-width: 900px) {

            .actions {

                grid-template-columns:
                    repeat(2, 1fr);

            }


            .products-grid {

                grid-template-columns:
                    repeat(2, 1fr);

            }

        }


        @media (max-width: 650px) {

            .navbar {

                padding: 0 5%;

            }


            .logo {

                font-size: 18px;

            }


            .container {

                width: 90%;

                padding-top: 30px;

            }


            .welcome h1 {

                font-size: 27px;

            }


            .actions {

                grid-template-columns: 1fr;

            }


            .profile-content {

                flex-direction: column;

                align-items: flex-start;

            }


            .profile-details {

                grid-template-columns: 1fr;

                width: 100%;

            }


            .products-grid {

                grid-template-columns: 1fr;

            }


            .products-header {

                flex-direction: column;

                align-items: flex-start;

                gap: 15px;

            }

        }

    </style>

</head>


<body>


<!-- =========================================
     NAVIGATION
========================================= -->

<header class="navbar">


    <div class="logo">

        🌱 Farmer<span>Marketplace</span>

    </div>


    <a href="logout.php"
       class="logout-btn">

        Logout

    </a>


</header>



<!-- =========================================
     MAIN CONTENT
========================================= -->

<main class="container">


    <!-- =====================================
         WELCOME
    ====================================== -->

    <section class="welcome">


        <div class="welcome-label">

            FARMER DASHBOARD

        </div>


        <h1>

            Welcome back,

            <span>
                <?php
                echo htmlspecialchars(
                    $farmer['full_name']
                );
                ?>
            </span>

        </h1>


        <p>

            Manage your products and marketplace
            activities from one place.

        </p>


    </section>



    <!-- =====================================
         QUICK ACTIONS
    ====================================== -->

    <section class="actions">


        <a href="add_product.php"
           class="action-card">


            <div class="action-icon">
                +
            </div>


            <h3>
                Add Product
            </h3>


            <p>
                List a new farm product for buyers.
            </p>


        </a>



        <a href="#products"
           class="action-card">


            <div class="action-icon">
                ▣
            </div>


            <h3>
                My Products
            </h3>


            <p>
                View your listed farm products.
            </p>


        </a>



        <a href="#profile"
           class="action-card">


            <div class="action-icon">
                ●
            </div>


            <h3>
                Farm Profile
            </h3>


            <p>
                View your farmer account information.
            </p>


        </a>


    </section>



    <!-- =====================================
         FARMER PROFILE
    ====================================== -->

    <section class="profile-section"
             id="profile">


        <h2 class="section-heading">

            Farmer Profile

        </h2>


        <div class="profile-content">


            <!-- PROFILE IMAGE -->

            <?php if (
                !empty($farmer['profile_image'])
            ) { ?>


                <img
                    src="../uploads/farmers/<?php
                        echo htmlspecialchars(
                            $farmer['profile_image']
                        );
                    ?>"
                    alt="Farmer Profile Image"
                    class="profile-image"
                >


            <?php } else { ?>


                <div class="profile-placeholder">

                    No profile image uploaded.

                </div>


            <?php } ?>



            <!-- PROFILE DETAILS -->

            <div class="profile-details">


                <div class="profile-item">

                    <strong>
                        Full Name
                    </strong>

                    <span>
                        <?php
                        echo htmlspecialchars(
                            $farmer['full_name']
                        );
                        ?>
                    </span>

                </div>


                <div class="profile-item">

                    <strong>
                        Email
                    </strong>

                    <span>
                        <?php
                        echo htmlspecialchars(
                            $farmer['email']
                        );
                        ?>
                    </span>

                </div>


                <div class="profile-item">

                    <strong>
                        Phone
                    </strong>

                    <span>
                        <?php
                        echo htmlspecialchars(
                            $farmer['phone']
                        );
                        ?>
                    </span>

                </div>


                <div class="profile-item">

                    <strong>
                        Village
                    </strong>

                    <span>
                        <?php
                        echo htmlspecialchars(
                            $farmer['village']
                        );
                        ?>
                    </span>

                </div>


                <div class="profile-item">

                    <strong>
                        District
                    </strong>

                    <span>
                        <?php
                        echo htmlspecialchars(
                            $farmer['district']
                        );
                        ?>
                    </span>

                </div>


                <div class="profile-item">

                    <strong>
                        State
                    </strong>

                    <span>
                        <?php
                        echo htmlspecialchars(
                            $farmer['state']
                        );
                        ?>
                    </span>

                </div>


            </div>


        </div>


    </section>



    <!-- =====================================
         PRODUCTS
    ====================================== -->

    <section id="products">


        <div class="products-header">


            <h2 class="products-title">

                My Products

                <span class="product-count">

                    <?php
                    echo $product_count;
                    ?>

                    product(s)

                </span>

            </h2>


            <a href="add_product.php"
               class="add-product-btn">

                + Add Product

            </a>


        </div>



        <?php if ($product_count > 0) { ?>


            <div class="products-grid">


                <?php while (
                    $product =
                    mysqli_fetch_assoc($product_result)
                ) { ?>


                    <article class="product-card">


                        <!-- PRODUCT IMAGE -->

                        <?php if (
                            !empty(
                                $product['product_image']
                            )
                        ) { ?>


                            <img
                                src="../uploads/products/<?php
                                    echo htmlspecialchars(
                                        $product['product_image']
                                    );
                                ?>"
                                alt="<?php
                                    echo htmlspecialchars(
                                        $product['product_name']
                                    );
                                ?>"
                                class="product-image"
                            >


                        <?php } else { ?>


                            <div class="no-product-image">

                                No product image

                            </div>


                        <?php } ?>



                        <!-- PRODUCT INFORMATION -->

                        <div class="product-content">


                            <div class="product-category">

                                <?php
                                echo htmlspecialchars(
                                    $product['category']
                                );
                                ?>

                            </div>


                            <h3 class="product-name">

                                <?php
                                echo htmlspecialchars(
                                    $product['product_name']
                                );
                                ?>

                            </h3>


                            <div class="product-info">


                                <p>

                                    <strong>
                                        Quantity:
                                    </strong>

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


                                <p class="price">

                                    ₹<?php
                                    echo htmlspecialchars(
                                        $product[
                                            'price_per_unit'
                                        ]
                                    );
                                    ?>

                                    /

                                    <?php
                                    echo htmlspecialchars(
                                        $product['unit']
                                    );
                                    ?>

                                </p>


                            </div>



                            <?php if (
                                !empty(
                                    $product['description']
                                )
                            ) { ?>


                                <p class="description">

                                    <?php
                                    echo htmlspecialchars(
                                        $product['description']
                                    );
                                    ?>

                                </p>


                            <?php } ?>


                        </div>


                    </article>


                <?php } ?>


            </div>


        <?php } else { ?>


            <div class="empty-products">


                <h3>
                    No Products Added Yet
                </h3>


                <p>
                    Start selling by adding your first
                    farm product.
                </p>


                <a href="add_product.php"
                   class="add-product-btn">

                    + Add Your First Product

                </a>


            </div>


        <?php } ?>


    </section>


</main>


</body>

</html>