<?php
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Farmer Marketplace | Farm Fresh. Direct. Better.</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<!-- =====================================================
     NAVBAR
     ===================================================== -->

<header class="navbar">

    <div class="logo">
        🌱 Farmer<span>Marketplace</span>
    </div>

    <nav class="nav-links">
        <a href="index.php">Home</a>
        <a href="#products">Products</a>
        <a href="#how-it-works">How It Works</a>
        <a href="#ai">AI Assistant</a>
        <a href="#about">About</a>
    </nav>

    <div class="nav-buttons">
        <a href="buyer/login.php" class="nav-login">Login</a>
        <a href="buyer/register.php" class="nav-register">
            Join Now
        </a>
    </div>

</header>


<!-- =====================================================
     HERO
     ===================================================== -->

<section class="hero">

    <div class="hero-content">

        <div class="hero-badge">
            🌾 DIRECT FROM FARMERS • FRESH FOR YOU
        </div>

        <h1>
            From the <span>Farm</span><br>
            Straight to Your <span>Table.</span>
        </h1>

        <p>
            A smarter marketplace connecting farmers directly
            with buyers. Buy fresh. Sell better. Grow together.
        </p>

        <div class="hero-buttons">

            <a href="buyer/register.php" class="btn btn-primary">
                🛒 Start Shopping
            </a>

            <a href="farmer/register.php" class="btn btn-secondary">
                👨‍🌾 Sell Your Produce
            </a>

        </div>

        <div class="hero-trust">

            <div>
                <strong>100%</strong>
                <small>Direct Selling</small>
            </div>

            <div>
                <strong>FRESH</strong>
                <small>Farm Products</small>
            </div>

            <div>
                <strong>AI</strong>
                <small>Price Assistance</small>
            </div>

        </div>

    </div>

</section>


<!-- =====================================================
     STATS
     ===================================================== -->

<section class="stats">

    <div class="stat-card">
        <span>🌾</span>
        <h2>Direct</h2>
        <p>Farmer to Buyer</p>
    </div>

    <div class="stat-card">
        <span>🥬</span>
        <h2>Fresh</h2>
        <p>Farm Products</p>
    </div>

    <div class="stat-card">
        <span>💰</span>
        <h2>Fair</h2>
        <p>Better Pricing</p>
    </div>

    <div class="stat-card">
        <span>🤖</span>
        <h2>Smart</h2>
        <p>AI Assistance</p>
    </div>

</section>


<!-- =====================================================
     PRODUCTS
     ===================================================== -->

<section class="section products-section" id="products">

    <div class="section-heading">

        <span class="mini-title">
            FRESH FROM THE FARM
        </span>

        <h2>
            Explore <span>Farm Fresh</span> Products
        </h2>

        <p>
            Discover fresh vegetables and agricultural products
            directly from local farmers.
        </p>

    </div>


    <div class="products">

        <div class="product-card">

            <div class="product-image tomato">
                🍅
            </div>

            <div class="product-info">

                <span class="product-category">
                    VEGETABLE
                </span>

                <h3>Fresh Tomatoes</h3>

                <p>
                    Farm fresh • Naturally grown
                </p>

                <div class="product-bottom">

                    <strong>₹40 / kg</strong>

                    <a href="buyer/register.php">
                        View →
                    </a>

                </div>

            </div>

        </div>


        <div class="product-card">

            <div class="product-image potato">
                🥔
            </div>

            <div class="product-info">

                <span class="product-category">
                    VEGETABLE
                </span>

                <h3>Fresh Potatoes</h3>

                <p>
                    Quality produce • Direct farmer
                </p>

                <div class="product-bottom">

                    <strong>₹35 / kg</strong>

                    <a href="buyer/register.php">
                        View →
                    </a>

                </div>

            </div>

        </div>


        <div class="product-card">

            <div class="product-image carrot">
                🥕
            </div>

            <div class="product-info">

                <span class="product-category">
                    VEGETABLE
                </span>

                <h3>Fresh Carrots</h3>

                <p>
                    Naturally grown • Fresh harvest
                </p>

                <div class="product-bottom">

                    <strong>₹50 / kg</strong>

                    <a href="buyer/register.php">
                        View →
                    </a>

                </div>

            </div>

        </div>


        <div class="product-card">

            <div class="product-image chilli">
                🌶️
            </div>

            <div class="product-info">

                <span class="product-category">
                    VEGETABLE
                </span>

                <h3>Fresh Chillies</h3>

                <p>
                    Fresh harvest • Quality produce
                </p>

                <div class="product-bottom">

                    <strong>₹60 / kg</strong>

                    <a href="buyer/register.php">
                        View →
                    </a>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- =====================================================
     AI PRICE ASSISTANT
     ===================================================== -->

<section class="ai-section" id="ai">

    <div class="ai-content">

        <div class="ai-icon">
            🤖
        </div>

        <span class="mini-title">
            SMART FARMING TECHNOLOGY
        </span>

        <h2>
            Don't Guess Your Price.
            <span>Ask AI.</span>
        </h2>

        <p>
            Our AI Price Assistant helps farmers understand
            possible selling prices using product information,
            quantity and other relevant factors.
        </p>

        <a href="farmer/login.php" class="btn btn-ai">
            🤖 Try AI Price Assistant
        </a>

    </div>


    <div class="ai-card">

        <div class="ai-card-header">

            <span>
                🤖 AI Price Assistant
            </span>

            <span class="online">
                ● Online
            </span>

        </div>

        <div class="ai-message">
            👨‍🌾 What price should I consider for my tomatoes?
        </div>

        <div class="ai-response">

            <strong>
                💡 Suggested Price Range
            </strong>

            <h3>
                ₹35 — ₹45 / kg
            </h3>

            <p>
                This is an AI-based estimated range.
                Actual market prices may vary.
            </p>

        </div>

        <div class="ai-input">

            <span class="typing-text">
                Ask AI about your produce...
            </span>

            <button>
                ➤
            </button>

        </div>

    </div>

</section>


<!-- =====================================================
     HOW IT WORKS
     ===================================================== -->

<section class="section how-section" id="how-it-works">

    <div class="section-heading">

        <span class="mini-title">
            SIMPLE PROCESS
        </span>

        <h2>
            How <span>Farmer Marketplace</span> Works
        </h2>

    </div>


    <div class="steps">

        <div class="step">

            <div class="step-number">
                01
            </div>

            <h3>
                Farmers Join
            </h3>

            <p>
                Farmers create an account and
                list their fresh produce.
            </p>

        </div>


        <div class="step">

            <div class="step-number">
                02
            </div>

            <h3>
                Buyers Discover
            </h3>

            <p>
                Buyers browse products and
                find fresh produce directly.
            </p>

        </div>


        <div class="step">

            <div class="step-number">
                03
            </div>

            <h3>
                Place an Order
            </h3>

            <p>
                Buyers add products to their
                cart and place an order.
            </p>

        </div>


        <div class="step">

            <div class="step-number">
                04
            </div>

            <h3>
                Farmers Deliver
            </h3>

            <p>
                Farmers manage orders and
                deliver directly to buyers.
            </p>

        </div>

    </div>

</section>


<!-- =====================================================
     FARMER CTA
     ===================================================== -->

<section class="farmer-section">

    <div class="farmer-content">

        <span class="mini-title">
            FOR FARMERS
        </span>

        <h2>
            Your Farm.
            <span>Your Products.</span>
            Your Price.
        </h2>

        <p>
            Sell directly to buyers, reach more customers
            and use AI-assisted price suggestions to make
            smarter selling decisions.
        </p>

        <a href="farmer/register.php" class="btn btn-farmer">
            👨‍🌾 Start Selling
        </a>

    </div>

</section>


<!-- =====================================================
     FEATURES
     ===================================================== -->

<section class="section about-section" id="about">

    <div class="section-heading">

        <span class="mini-title">
            WHY FARMER MARKETPLACE?
        </span>

        <h2>
            Built for <span>Farmers & Buyers</span>
        </h2>

    </div>


    <div class="features">

        <div class="feature-card">

            <div class="feature-icon">
                👨‍🌾
            </div>

            <h3>
                Direct Connection
            </h3>

            <p>
                Connect farmers directly with buyers
                and reduce unnecessary middlemen.
            </p>

        </div>


        <div class="feature-card">

            <div class="feature-icon">
                💰
            </div>

            <h3>
                Transparent Pricing
            </h3>

            <p>
                Give farmers and buyers a clearer
                understanding of product pricing.
            </p>

        </div>


        <div class="feature-card">

            <div class="feature-icon">
                🤖
            </div>

            <h3>
                AI Assistance
            </h3>

            <p>
                Help farmers make informed selling
                decisions with AI-powered assistance.
            </p>

        </div>


        <div class="feature-card">

            <div class="feature-icon">
                🛒
            </div>

            <h3>
                Easy Ordering
            </h3>

            <p>
                Buyers can discover products,
                add them to a cart and order easily.
            </p>

        </div>

    </div>

</section>


<!-- =====================================================
     FINAL CTA
     ===================================================== -->

<section class="final-cta">

    <h2>
        Ready to Make Farming
        <span>Smarter?</span>
    </h2>

    <p>
        Join the marketplace connecting farms directly
        with the people who need them.
    </p>

    <div>

        <a href="buyer/register.php" class="btn btn-primary">
            🛒 I'm a Buyer
        </a>

        <a href="farmer/register.php" class="btn btn-secondary">
            🌾 I'm a Farmer
        </a>

    </div>

</section>


<!-- =====================================================
     FOOTER
     ===================================================== -->

<footer class="footer">

    <div class="footer-logo">
        🌱 FarmerMarketplace
    </div>

    <p>
        Connecting farmers directly with buyers.
    </p>

    <div class="footer-links">

        <a href="index.php">
            Home
        </a>

        <a href="#products">
            Products
        </a>

        <a href="#how-it-works">
            How It Works
        </a>

        <a href="#ai">
            AI Assistant
        </a>

        <a href="#about">
            About
        </a>

    </div>

    <p class="copyright">
        © 2026 Farmer Marketplace. All rights reserved.
    </p>

</footer>


<!-- =====================================================
     JAVASCRIPT
     ===================================================== -->

<script src="assets/js/script.js"></script>

</body>

</html>