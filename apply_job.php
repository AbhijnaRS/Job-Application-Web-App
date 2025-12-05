<?php
session_start();
include 'db_connection.php';

// Ensure the user is logged in as an applicant
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'applicant') {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $job_id = $_POST['job_id'];
    $applicant_id = $_SESSION['user_id'];

    // Check if a CV is uploaded
    if (isset($_FILES['cv']) && $_FILES['cv']['error'] === 0) {
        $cv_name = $_FILES['cv']['name'];
        $cv_tmp = $_FILES['cv']['tmp_name'];
        $cv_path = 'uploads/' . uniqid() . '_' . $cv_name;

        // Move the uploaded file to the "uploads" folder
        if (move_uploaded_file($cv_tmp, $cv_path)) {
            // Insert application into the database
            $query = "INSERT INTO applications (job_id, applicant_id, cv_path) 
                      VALUES ('$job_id', '$applicant_id', '$cv_path')";
            if (mysqli_query($conn, $query)) {
                echo "Application submitted successfully!";
                header('Location: applicant_dashboard.php');
                exit();
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        } else {
            echo "Failed to upload CV.";
        }
    } else {
        echo "Please upload your CV.";
    }
} elseif (isset($_GET['job_id'])) {
    $job_id = $_GET['job_id'];
} else {
    echo "Invalid request.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for Job</title>
</head>
<body>
    <h1>Apply for Job</h1>
    <form action="apply_job.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="job_id" value="<?= $job_id; ?>">
        <label for="cv">Upload Your CV:</label>
        <input type="file" name="cv" id="cv" required>
        <button type="submit">Submit Application</button>
    </form>
</body>
</html>
