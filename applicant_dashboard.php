<?php
session_start();
include 'db_connection.php';

// Ensure the user is logged in as an applicant
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'applicant') {
    header('Location: login.php');
    exit();
}

// Fetch all jobs
$query = "SELECT jobs.*, users.username AS recruiter_name FROM jobs 
          JOIN users ON jobs.recruiter_id = users.id";
$result = mysqli_query($conn, $query);

// Fetch all applications by the current applicant
$applicant_id = $_SESSION['user_id'];
$applications_query = "SELECT applications.*, jobs.title AS job_title FROM applications 
                       JOIN jobs ON applications.job_id = jobs.id 
                       WHERE applications.applicant_id = '$applicant_id'";
$applications_result = mysqli_query($conn, $applications_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applicant Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            text-align: center;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            margin: 0;
            font-size: 24px;
        }

        header form button {
            background-color: #d9534f;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        header form button:hover {
            background-color: #c9302c;
        }

        h2 {
            color: #333;
            text-align: center;
            margin-top: 20px;
        }

        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f4f4f4;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        a {
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }

        .container {
            margin: 0 auto;
            max-width: 1200px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Welcome, <?= htmlspecialchars($_SESSION['username']); ?></h1>
        <form action="logout.php" method="POST">
            <button type="submit" name="logout">Logout</button>
        </form>
    </header>

    <div class="container">
        <h2>Available Jobs</h2>
        <table>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Skills Required</th>
                <th>Location</th>
                <th>Salary</th>
                <th>Posted By</th>
                <th>Action</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= htmlspecialchars($row['title']); ?></td>
                <td><?= htmlspecialchars($row['description']); ?></td>
                <td><?= htmlspecialchars($row['skills_required']); ?></td>
                <td><?= htmlspecialchars($row['location']); ?></td>
                <td><?= htmlspecialchars($row['salary']); ?></td>
                <td><?= htmlspecialchars($row['recruiter_name']); ?></td>
                <td><a href="apply_job_form.php?job_id=<?= $row['id']; ?>">Apply</a></td>
            </tr>
            <?php endwhile; ?>
        </table>

        <h2>Your Applications</h2>
        <table>
            <tr>
                <th>Job Title</th>
                <th>CV</th>
                <th>Status</th>
                <th>Applied At</th>
            </tr>
            <?php while ($application = mysqli_fetch_assoc($applications_result)): ?>
            <tr>
                <td><?= htmlspecialchars($application['job_title']); ?></td>
                <td><a href="<?= $application['cv_path']; ?>" target="_blank">View CV</a></td>
                <td><?= htmlspecialchars($application['status']); ?></td>
                <td><?= htmlspecialchars($application['applied_at']); ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
