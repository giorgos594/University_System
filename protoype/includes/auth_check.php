<?php
session_start();

/* ============================
   ΕΛΕΓΧΟΣ ΣΥΝΔΕΣΗΣ
============================ */
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

/* ============================
   RBAC – ΕΛΕΓΧΟΣ ΡΟΛΟΥ
   (μόνο αν έχει οριστεί)
============================ */
if (isset($required_role) && $_SESSION['role_id'] != $required_role) {
    echo "<h2 style='color:red; text-align:center;'>Forbidden Action</h2>";
    echo "<p style='text-align:center;'>You do not have permission to access this page.</p>";
    exit;
}
