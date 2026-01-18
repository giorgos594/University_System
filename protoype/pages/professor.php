<?php
// Require professor access.
$required_role = 2;
include("../includes/auth_check.php");
include("../includes/header.php");


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div class="dashboard">
        <!-- Personalized greeting for the professor role. -->
        <h1>Welcome Professor <?= htmlspecialchars($_SESSION['username']) ?></h1>

        <div class="card">
            <h3>User Information</h3>
            <p><strong>User ID:</strong> <?= $_SESSION['user_id'] ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($_SESSION['email']) ?></p>
            <p><strong>Role:</strong> <?= ($_SESSION['role_id'] == 1) ? 'Student' : 'Professor' ?></p>
        </div>
    </div>
</body>

</html>

<style>
    .dashboard {
        width: 90%;
        max-width: 800px;
        margin: 60px auto;
        text-align: center;
    }

    .dashboard h1 {
        margin-bottom: 30px;
        color: #333;
    }

    .card {
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        text-align: left;
    }

    .card h3 {
        margin-bottom: 15px;
        border-bottom: 1px solid #ddd;
        padding-bottom: 8px;
    }

    .card p {
        margin: 10px 0;
        font-size: 16px;
    }
</style>


<?php
include("../includes/footer.php");
?>