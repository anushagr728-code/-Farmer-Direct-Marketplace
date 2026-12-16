<?php
session_start();

include "../config/db.php";

$message = "";

// Display registration success message
if (isset($_SESSION['success_message'])) {
    $message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}

// Farmer Login
if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM farmers WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $farmer = mysqli_fetch_assoc($result);

        if (password_verify($password, $farmer['password'])) {

            $_SESSION['farmer_id'] = $farmer['farmer_id'];
            $_SESSION['farmer_name'] = $farmer['full_name'];

            header("Location: dashboard.php");
            exit();

        } else {

            $message = "Incorrect password.";
        }

    } else {

        $message = "Farmer account not found.";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Farmer Login</title>
</head>

<body>

<h2>Farmer Login</h2>

<?php if ($message != ""): ?>
    <p>
        <?php echo htmlspecialchars($message); ?>
    </p>
<?php endif; ?>

<form method="POST">

    <label>Email:</label><br>
    <input type="email" name="email" required>
    <br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required>
    <br><br>

    <button type="submit" name="login">Login</button>

</form>

<p>Not registered?
    <a href="register.php">Register here</a>
</p>

</body>
</html>