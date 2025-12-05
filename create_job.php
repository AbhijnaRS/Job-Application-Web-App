<?php
session_start();
include 'db_connection.php';

// Check if the user is logged in and is a recruiter
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'recruiter') {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $skills = $_POST['skills'];
    $location = $_POST['location'];
    $salary = $_POST['salary'];
    $deadline = $_POST['deadline'];
    $recruiter_id = $_SESSION['user_id'];

    $query = "INSERT INTO jobs (recruiter_id, title, description, skills_required, location, salary, deadline, status)
              VALUES ('$recruiter_id', '$title', '$description', '$skills', '$location', '$salary', '$deadline', 'active')";

    if (mysqli_query($conn, $query)) {
        header('Location: recruiter_dashboard.php');
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Job</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f8e0;
            margin: 0;
            padding: 0;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-top: 20px;
            font-size: 28px;
        }

        form {
            max-width: 600px;
            margin: 30px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #555;
        }

        input, textarea, button {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }

        textarea {
            resize: vertical;
        }

        button {
            background: #4CAF50;
            color: #fff;
            border: none;
            cursor: pointer;
            font-size: 18px;
            transition: background 0.3s ease;
        }

        button:hover {
            background: #45a049;
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            display: inline-block;
            text-decoration: none;
            background: #007BFF;
            color: #fff;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .back-link a:hover {
            background: #0056b3;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <h1>Create Job Post</h1>
    <form method="POST">
        <label>Job Title:</label><br>
        <input type="text" name="title" required><br>

        <label>Job Description:</label><br>
        <textarea name="description" required></textarea><br>

        <label>Skills Required:</label><br>
        <input type="text" name="skills" required><br>

        <label>Location:</label><br>
        <input type="text" name="location" required><br>

        <label>Salary:</label><br>
        <input type="number" name="salary" required><br>

        <label>Application Deadline:</label><br>
        <input type="date" name="deadline" required><br>

        <button type="submit">Post Job</button>
    </form>
    <a href="recruiter_dashboard.php">Back to Dashboard</a>
</body>
</html>
