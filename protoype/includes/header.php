<?php
// Ensure a session is active so navigation can react to login state.
if(session_status() === PHP_SESSION_NONE)
{
    session_start();
} ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>University System</title>
    
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 0;
        }

        nav {
            background: #333;
            padding: 15px;
            text-align: center;
            justify-content: center;
            gap: 20px;
            display: flex;
        }

        nav a {
            color: white;
            margin-left: 30px;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .container {
            width: 90%;
            max-width: 900px;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

    <nav>
        <a href="../public/index.php">Home</a>

        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="../auth/logout.php">Logout</a>
        <?php else: ?>
            <a href="../auth/login.php">Login</a>
            <a href="../auth/register.php">Register</a>
        <?php endif; ?>
    </nav>