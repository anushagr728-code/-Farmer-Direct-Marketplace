<?php

session_start();

include("../config/db.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT buyer_id, full_name, email, password
            FROM buyers
            WHERE email = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "s",
        $email
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $buyer = mysqli_fetch_assoc($result);

        if (password_verify($password, $buyer["password"])) {

            $_SESSION["buyer_id"] = $buyer["buyer_id"];
            $_SESSION["buyer_name"] = $buyer["full_name"];
            $_SESSION["buyer_email"] = $buyer["email"];

            header("Location: dashboard.php");
            exit();

        } else {

            $message = "Incorrect password.";

        }

    } else {

        $message = "No account found with this email.";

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

    <title>Buyer Login | Farmer Marketplace</title>

    <link rel="stylesheet"
          href="../assets/css/style.css">

</head>

<body>

<div class="register-container">

    <h1>🛒 Welcome Back</h1>

    <p>Login to your Farmer Marketplace account</p>

    <?php if ($message != ""): ?>

        <div class="message">
            <?php echo $message; ?>
        </div>

    <?php endif; ?>


    <form method="POST">

        <input
            type="email"
            name="email"
            placeholder="Email Address"
            required
        >

        <input
            type="password"
            name="password"
            placeholder="Password"
            required
        >

        <button type="submit">
            Login
        </button>

    </form>


    <p>
        Don't have an account?
        <a href="register.php">Create Account</a>
    </p>

</div>

</body>

</html>