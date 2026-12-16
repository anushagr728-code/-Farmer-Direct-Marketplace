<?php

include("../config/db.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = $_POST["full_name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $password = $_POST["password"];
    $address = $_POST["address"];
    $city = $_POST["city"];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO buyers
            (full_name, email, phone, password, address, city)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssssss",
        $full_name,
        $email,
        $phone,
        $hashed_password,
        $address,
        $city
    );

    if (mysqli_stmt_execute($stmt)) {

        $message = "Registration successful! You can now login.";

    } else {

        $message = "Registration failed. Email may already exist.";

    }

    mysqli_stmt_close($stmt);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Buyer Registration | Farmer Marketplace</title>

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>

<body>

<div class="register-container">

    <h1>🛒 Join Farmer Marketplace</h1>

    <p>Create your buyer account</p>

    <?php if ($message != ""): ?>

        <div class="message">
            <?php echo $message; ?>
        </div>

    <?php endif; ?>

    <form method="POST">

        <input
            type="text"
            name="full_name"
            placeholder="Full Name"
            required
        >

        <input
            type="email"
            name="email"
            placeholder="Email Address"
            required
        >

        <input
            type="text"
            name="phone"
            placeholder="Phone Number"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Password"
            required
        >

        <input
            type="text"
            name="address"
            placeholder="Delivery Address"
            required
        >

        <input
            type="text"
            name="city"
            placeholder="City"
            required
        >

        <button type="submit">
            Create Buyer Account
        </button>

    </form>

    <p>
        Already have an account?
        <a href="login.php">Login</a>
    </p>

</div>

</body>

</html>