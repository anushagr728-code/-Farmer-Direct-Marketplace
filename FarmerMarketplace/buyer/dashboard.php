<?php

session_start();

if (!isset($_SESSION["buyer_id"])) {

    header("Location: login.php");
    exit();

}

$buyer_name = $_SESSION["buyer_name"];
$buyer_email = $_SESSION["buyer_email"];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Buyer Dashboard | Farmer Marketplace</title>

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>

<body>


<header class="navbar">

    <div class="logo">
        🌱 Farmer<span>Marketplace</span>
    </div>


    <div class="nav-buttons">

        <a href="logout.php"
           class="nav-register">

            Logout

        </a>

    </div>

</header>



<section class="section">


    <div class="section-heading">


        <span class="mini-title">
            BUYER DASHBOARD
        </span>


        <h2>

            Welcome,

            <span>
                <?php
                echo htmlspecialchars(
                    $buyer_name
                );
                ?>
            </span>

            👋

        </h2>


        <p>
            You are successfully logged in.
        </p>


    </div>



    <div class="features">


        <!-- BROWSE PRODUCTS -->

        <a href="products.php"
           style="text-decoration: none; color: inherit;">

            <div class="feature-card">


                <div class="feature-icon">
                    🛒
                </div>


                <h3>
                    Browse Products
                </h3>


                <p>

                    Discover fresh products directly
                    from farmers.

                </p>


            </div>

        </a>



        <!-- MY ORDERS -->

        <a href="my_orders.php"
           style="text-decoration: none; color: inherit;">

            <div class="feature-card">


                <div class="feature-icon">
                    📦
                </div>


                <h3>
                    My Orders
                </h3>


                <p>
                    View and track your orders.
                </p>


            </div>

        </a>



        <!-- MY ACCOUNT -->

        <div class="feature-card">


            <div class="feature-icon">
                👤
            </div>


            <h3>
                My Account
            </h3>


            <p>

                Email:

                <?php
                echo htmlspecialchars(
                    $buyer_email
                );
                ?>

            </p>


        </div>


    </div>


</section>


</body>

</html>