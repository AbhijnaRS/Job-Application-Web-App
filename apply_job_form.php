<?php
session_start();
include 'db_connection.php';

// Ensure the user is logged in as an applicant
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'applicant') {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['job_id'])) {
    echo "Invalid job selection.";
    exit();
}

$job_id = $_GET['job_id'];
$applicant_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $cv_file = $_FILES['cv'];

    // Validate uploaded CV
    $cv_path = 'uploads/' . uniqid() . '_' . basename($cv_file['name']);
    if (move_uploaded_file($cv_file['tmp_name'], $cv_path)) {
        // Insert application into the database
        $query = "INSERT INTO applications (job_id, applicant_id, name, email, phone, cv_path, applied_at) 
                  VALUES ('$job_id', '$applicant_id', '$name', '$email', '$phone', '$cv_path', NOW())";
        if (mysqli_query($conn, $query)) {
            echo "Application submitted successfully!";
            header('Location: applicant_dashboard.php');
            exit();
        } else {
            echo "Error submitting application: " . mysqli_error($conn);
        }
    } else {
        echo "Failed to upload CV. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for Job</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f8e0;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 100%;
            max-width: 500px;
        }
        h1 {
            font-size: 24px;
            color: #333;
            text-align: center;
        }
        form {
            margin-top: 20px;
        }
        label {
            font-weight: bold;
            color: #555;
            display: block;
            margin-bottom: 5px;
        }
        input[type="text"], input[type="email"], input[type="tel"], input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }
        button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }
        button:hover {
            background-color: #45a049;
        }
        .back-button {
            margin-top: 10px;
            text-align: center;
        }
        .back-button a {
            text-decoration: none;
            color: #007BFF;
            font-size: 14px;
        }
        .back-button a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Apply for Job</h1>
        <form action="" method="POST" enctype="multipart/form-data">
            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="phone">Phone Number:</label>
            <input type="tel" id="phone" name="phone" required>

            <label for="cv">Upload CV:</label>
            <input type="file" id="cv" name="cv" accept=".pdf,.doc,.docx" required>

            <button type="submit">Submit Application</button>
        </form>
        <div class="back-button">
            <a href="applicant_dashboard.php">&larr; Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
