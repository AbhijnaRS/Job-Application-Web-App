<?php
session_start();
if (isset($_POST['logout'])) {
    // Destroy the session
    session_destroy();

    // Redirect to the login page
    header('Location: login.html');
    exit();
}
?>

