<?php
session_start();
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $job_id = $_POST['job_id'];

    // Delete the job
    $query = "DELETE FROM jobs WHERE id = '$job_id'";
    if (mysqli_query($conn, $query)) {
        echo "Job deleted successfully!";
        header('Location: recruiter_dashboard.php');
        exit();
    } else {
        echo "Error deleting job: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request.";
}
?>
