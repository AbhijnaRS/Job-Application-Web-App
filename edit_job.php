<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'recruiter') {
    header('Location: login.php');
    exit();
}

$job_id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $skills = $_POST['skills'];
    $location = $_POST['location'];
    $salary = $_POST['salary'];
    $deadline = $_POST['deadline'];

    $query = "UPDATE jobs SET title='$title', description='$description', skills_required='$skills',
              location='$location', salary='$salary', deadline='$deadline' WHERE id='$job_id'";

    if (mysqli_query($conn, $query)) {
        header('Location: recruiter_dashboard.php');
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    $query = "SELECT * FROM jobs WHERE id='$job_id'";
    $result = mysqli_query($conn, $query);
    $job = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Job</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f9f4;
            color: #333;
            margin: 0;
            padding: 0;
        }

        h1 {
            text-align: center;
            color: #388e3c; /* Light Green Color */
            margin-top: 20px;
        }

        form {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 8px;
            
        }

        label {
            font-weight: bold;
            color: #388e3c;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"],
        textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            background-color: #388e3c;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            display: block;
            margin: 20px auto; /* Center the button */
        }

        button:hover {
            background-color: #66bb6a;
        }

        .back-button {
            background-color: #388e3c;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            display: block;
            margin: 20px auto;
        }

        .back-button:hover {
            background-color: #66bb6a;
        }
    </style>
</head>
<body>
    <h1>Edit Job Post</h1>
    <form method="POST">
        <label>Job Title:</label><br>
        <input type="text" name="title" value="<?php echo $job['title']; ?>" required><br>

        <label>Job Description:</label><br>
        <textarea name="description" required><?php echo $job['description']; ?></textarea><br>

        <label>Skills Required:</label><br>
        <input type="text" name="skills" value="<?php echo $job['skills_required']; ?>" required><br>

        <label>Location:</label><br>
        <input type="text" name="location" value="<?php echo $job['location']; ?>" required><br>

        <label>Salary:</label><br>
        <input type="number" name="salary" value="<?php echo $job['salary']; ?>" required><br>

        <label>Application Deadline:</label><br>
        <input type="date" name="deadline" value="<?php echo $job['deadline']; ?>" required><br>

        <button type="submit">Update Job</button>
    </form>
    <a href="recruiter_dashboard.php">Back to Dashboard</a>
</body>
</html>
