<?php

include("../config/db.php");

// Messaging scaffold for user feedback.
$message = "";
$message_type = "";

// Handle registration submission.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $role = $_POST["role"];
    $secret_code = $_POST["secret_code"];

    $valid = false;

    if ($role == "student" && $secret_code == "STUD2025") {
        $valid = true;
    }

    if ($role == "professor" && $secret_code == "PROF2025") {
        $valid = true;
    }

    if (!$valid) {
        // Reject wrong registration codes.
        $message = "Invalid registration code. ";
        $message_type = "error";
    } else {
        // Hash the password and resolve the numeric role id.
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $role_query = "SELECT role_id FROM roles WHERE role_name = '$role'";
        $role_result = mysqli_query($conn, $role_query);
        $role_row = mysqli_fetch_assoc($role_result);

        if (!$role_row) {
            $message = "Role not found.";
            $message_type = "error";
        } else {
            $role_id = $role_row["role_id"];

            // Ensure email uniqueness before inserting.
            $check_email = "SELECT user_id FROM users WHERE email = '$email'";
            $check_result = mysqli_query($conn, $check_email);

            if (mysqli_num_rows($check_result) > 0) {
                $message = "Email already exists. Please use a different email.";
                $message_type = "error";
            } else {
                // Create the user record with hashed password.
                $insert = "INSERT INTO users (username, email, password, role_id)
      VALUES('$username', '$email', '$hashed_password', $role_id)";

                $insert_result =  mysqli_query($conn, $insert);

                if ($insert_result) {
                    $message = "Registration successful!";
                    $message_type = "success";
                } else {
                    $message = "Database error: " . mysqli_error($conn);
                    $message_type = "error";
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
    <title>Register</title>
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
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            text-align: left;
            width: 90%;
            margin-left: auto;
            margin-right: auto;
            font-weight: bold;
        }

        input,
        select {
            display: block;
            width: 100%;
            max-width: 320px;
            padding: 10px;
            margin: 0 auto;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        button {
            display: block;
            width: 100%;
            max-width: 320px;
            padding: 12px;
            margin: 25px auto 0 auto;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }


        button:hover {
            background: #218838;
        }

        a {
            display: block;
            margin-top: 20px;
            text-align: center;
            color: #007bff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>User Registration</h2>
        <?php if ($message !== ""): ?>
            <p style="
        text-align:center;
        color: <?php echo ($message_type === 'success') ? 'green' : 'red'; ?>;
        font-weight: bold;
    ">
                <?php echo $message; ?>
            </p>
        <?php endif; ?>
        <form method="post" action="">
            <label>Username</label>
            <input type="text" name="username" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <label>Role</label>
            <select name="role" required>
                <option value="">-- Select Role --</option>
                <option value="student">Student</option>
                <option value="professor">Professor</option>
            </select>

            <label>Registration Code</label>
            <input type="text" name="secret_code" required>

            <button type="submit">Register</button>
        </form>

        <a href="../public/index.php">Back to Home</a>
    </div>

</body>

</html>


<?php include("../includes/footer.php") ?>