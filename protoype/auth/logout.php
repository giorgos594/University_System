<?php
session_start();

// Clear session data and return to the public landing page.
session_destroy();

header("Location: ../public/index.php");
exit;
