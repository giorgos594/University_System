<?php
session_start();

// Bring in the DB connection and prepare flash messaging values.
include("../config/db.php");
$message = "";
$message_type = "";

// Handle login form submission.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) or empty($password)) {
        $message = "No empty inputs";
        $message_type = "error";
    } else {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "Invalid email";
            $message_type = "error";
        } else {
            // Look up user by email.
            $query = "SELECT user_id, username,email, password, role_id
        FROM users
        WHERE email = '$email'";
            $query_result = mysqli_query($conn, $query);
            if (mysqli_num_rows($query_result) < 1) {
                $message = "User not found with this email";
                $message_type = "error";
            } else {
                $row_result = mysqli_fetch_assoc($query_result);
                // Verify provided password against stored hash.
                if (!password_verify($password, $row_result['password'])) {
                    $message = "This password does not match the email you have given";
                    $message_type = "error";
                } else {
                    // Persist session data and redirect based on role.
                    $_SESSION['user_id'] = $row_result['user_id'];
                    $_SESSION['username'] = $row_result['username'];
                    $_SESSION['email'] = $row_result['email'];
                    $_SESSION['role_id'] = $row_result['role_id'];

                    header("Location: ../pages/dashboard.php");
                    exit;
                }
            }
        }
    }
}


?>

<?php include("../includes/header.php"); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
        }

        .container {
            width: 400px;
            margin: 80px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
        }

        input {
            display: block;
            width: 100%;
            max-width: 320px;
            padding: 10px;
            margin: 15px auto;
        }

        button {
            display: block;
            width: 100%;
            max-width: 320px;
            padding: 12px;
            margin: 20px auto;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Login</h2>
        <?php if ($message !== "") {
            if ($message_type === "success") {
                $color = "green";
            } else {
                $color = "red";
            }

            echo '<p style="text-align:center; color:' . $color . '; font-weight:bold;">' . $message . '</p>';
        }
        ?>

        <form method="post">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

        <a href="../public/index.php">Back to Home</a>
    </div>
</body>

</html>


<?php include("../includes/footer.php") ?>