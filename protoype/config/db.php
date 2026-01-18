<?php

// Basic MySQL connection settings for the university_system database.
$db_server = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "university_system";
$conn = "";

// Open the database connection; on failure, surface a simple error.
try {
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);
} catch (mysqli_sql_exception) {
    echo "fail";
}






