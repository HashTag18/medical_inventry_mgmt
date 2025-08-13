<?php
// This script is included at the top of every protected page via index.php router
if (!is_logged_in()) {
    header("Location: login.php");
    exit();
}