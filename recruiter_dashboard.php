<?php
session_start();
include 'db_connection.php';

// Ensure the user is logged in as a recruiter
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'recruiter') {
    header('Location: login.php');
    exit();
}

$recruiter_id = $_SESSION['user_id']; // Logged-in recruiter ID

// Fetch all job posts for this recruiter
$jobs_query = "SELECT * FROM jobs WHERE recruiter_id = ?";
$stmt = $conn->prepare($jobs_query);
$stmt->bind_param("i", $recruiter_id);
$stmt->execute();
$jobs_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recruiter Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color:#f0f8e0;
            color: #333;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background-color: #ffffff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #ddd;
        }
        header h1 {
            font-size: 24px;
            margin: 0;
        }
        header button {
            padding: 8px 16px;
            font-size: 14px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        header button:hover {
            background-color: #0056b3;
        }
        h2 {
            margin-top: 20px;
            color: #444;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .actions a {
            color: #007bff;
            text-decoration: none;
            margin-right: 10px;
        }
        .actions a:hover {
            text-decoration: underline;
        }
        .actions button {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 4px;
        }
        .actions button:hover {
            background-color: #c82333;
        }
        .post-job {
            display: inline-block;
            margin: 10px 0;
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .post-job:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1 >Welcome, <?= htmlspecialchars($_SESSION['username']); ?></h1>
            <form action="logout.php" method="POST" style="margin: 0;">
                <button type="submit" name="logout">Logout</button>
            </form>
        </header>

        <h2>Your Job Posts</h2>
        <a href="create_job.php" class="post-job">Post a New Job</a>

        <table>
            <thead>
                <tr>
                    <th>Job Title</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($job = $jobs_result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($job['title']); ?></td>
                        <td><?= htmlspecialchars($job['description']); ?></td>
                        <td><?= htmlspecialchars($job['status']); ?></td>
                        <td class="actions">
                            <a href="edit_job.php?id=<?= $job['id']; ?>">Edit</a>
                            <form action="delete_job.php" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this job?');">
                                <input type="hidden" name="job_id" value="<?= $job['id']; ?>">
                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <h2>Applicants for Each Job</h2>
        <?php
        $jobs_result->data_seek(0); // Reset result set for reuse
        while ($job = $jobs_result->fetch_assoc()):
            $job_id = $job['id'];

            $applications_query = "
                SELECT applications.*, users.username AS applicant_name 
                FROM applications 
                JOIN users ON applications.applicant_id = users.id 
                WHERE applications.job_id = ?";
            $stmt_app = $conn->prepare($applications_query);
            $stmt_app->bind_param("i", $job_id);
            $stmt_app->execute();
            $applications_result = $stmt_app->get_result();
        ?>
            <h3><?= htmlspecialchars($job['title']); ?></h3>
            <table>
                <thead>
                    <tr>
                        <th>Applicant Name</th>
                        <th>CV</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($application = $applications_result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($application['applicant_name']); ?></td>
                            <td><a href="<?= $application['cv_path']; ?>" target="_blank">View CV</a></td>
                            <td><?= htmlspecialchars($application['status']); ?></td>
                            <td>
                                <form action="update_status.php" method="POST" style="display: inline;">
                                    <input type="hidden" name="application_id" value="<?= $application['id']; ?>">
                                    <select name="status" required>
                                        <option value="shortlisted" <?= $application['status'] === 'shortlisted' ? 'selected' : ''; ?>>Shortlist</option>
                                        <option value="selected" <?= $application['status'] === 'selected' ? 'selected' : ''; ?>>Select</option>
                                        <option value="rejected" <?= $application['status'] === 'rejected' ? 'selected' : ''; ?>>Reject</option>
                                    </select>
                                    <button type="submit">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endwhile; ?>
    </div>
</body>
</html>
