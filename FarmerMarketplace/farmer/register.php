<?php
require_once "../config/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];
    $village = trim($_POST["village"]);
    $district = trim($_POST["district"]);
    $state = trim($_POST["state"]);

    // Check existing email
    $check = mysqli_prepare(
        $conn,
        "SELECT farmer_id FROM farmers WHERE email = ?"
    );

    mysqli_stmt_bind_param($check, "s", $email);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);

    if (mysqli_stmt_num_rows($check) > 0) {

        $message = "Email already registered!";

    } else {

        // Hash password
        $hashed_password = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $profile_image = "";

        // Image upload
        if (
            isset($_FILES["profile_image"]) &&
            $_FILES["profile_image"]["error"] === UPLOAD_ERR_OK
        ) {

            $upload_dir = "../uploads/farmers/";

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $tmp_name = $_FILES["profile_image"]["tmp_name"];

            $image_info = getimagesize($tmp_name);

            if ($image_info === false) {

                $message = "Please select a valid image.";

            } elseif ($_FILES["profile_image"]["size"] > 5 * 1024 * 1024) {

                $message = "Image size must be less than 5 MB.";

            } else {

                $extension = strtolower(
                    pathinfo(
                        $_FILES["profile_image"]["name"],
                        PATHINFO_EXTENSION
                    )
                );

                $allowed_extensions = [
                    "jpg", "jpeg", "png", "gif", "webp"
                ];

                if (!in_array($extension, $allowed_extensions)) {

                    $message = "Invalid image format.";

                } else {

                    $file_name = time() . "_" . uniqid() . "." . $extension;

                    $target_file = $upload_dir . $file_name;

                    if (move_uploaded_file($tmp_name, $target_file)) {

                        $profile_image = $file_name;

                    } else {

                        $message = "Image upload failed.";
                    }
                }
            }

        } else {

            $message = "Please select a profile image.";
        }

        // Insert farmer
        if ($message == "") {

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO farmers
                (
                    full_name,
                    email,
                    phone,
                    password,
                    village,
                    district,
                    state,
                    profile_image,
                    created_at
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "ssssssss",
                $full_name,
                $email,
                $phone,
                $hashed_password,
                $village,
                $district,
                $state,
                $profile_image
            );

            if (mysqli_stmt_execute($stmt)) {

                $_SESSION['success_message'] =
                    "Registration successful! Please login.";

                mysqli_stmt_close($stmt);
                mysqli_stmt_close($check);

                header("Location: login.php");
                exit();

            } else {

                $message = "Registration failed: " .
                           mysqli_stmt_error($stmt);
            }

            mysqli_stmt_close($stmt);
        }
    }

    mysqli_stmt_close($check);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Farmer Registration</title>
</head>

<body>

    <h2>Farmer Registration 🌱</h2>

    <?php if ($message != ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Full Name:</label><br>
        <input type="text" name="full_name" required>
        <br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required>
        <br><br>

        <label>Phone:</label><br>
        <input type="text" name="phone" required>
        <br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required>
        <br><br>

        <label>Village:</label><br>
        <input type="text" name="village" required>
        <br><br>

        <label>District:</label><br>
        <input type="text" name="district" required>
        <br><br>

        <label>State:</label><br>
        <input type="text" name="state" required>
        <br><br>

        <label>Profile Image:</label><br>
        <input type="file" name="profile_image"
               accept="image/*" required>
        <br><br>

        <button type="submit">Register</button>

    </form>

</body>
</html>