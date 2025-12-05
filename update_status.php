<?php
session_start();
include 'db_connection.php';

// Ensure the user is logged in as a recruiter
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'recruiter') {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $application_id = $_POST['application_id'];
    $status = $_POST['status'];

    // Update the status of the application
    $query = "UPDATE applications SET status = '$status' WHERE id = '$application_id'";
    if (mysqli_query($conn, $query)) {
        header('Location: recruiter_dashboard.php');
        exit();
    } else {
        echo "Error updating status: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request.";
}
?>
