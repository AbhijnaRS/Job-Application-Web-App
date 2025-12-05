<?php
session_start();
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['username'] = $user['username'];

        if ($user['role'] == 'recruiter') {
            header('Location: recruiter_dashboard.php');
        } else {
            header('Location: applicant_dashboard.php');
        }
    } else {
        echo "<div style='background-color: #d4edda; color: #155724; padding: 20px; border: 1px solid #c3e6cb; border-radius: 5px; font-family: Arial, sans-serif; text-align: center;'>
        <h1 style='margin: 0;'>Invalid username or password.</h1>
        <a href='login.html' style='color: #0056b3; font-weight: bold; text-decoration: none; font-size: 18px; padding: 5px 10px; border: 1px solid #0056b3; border-radius: 3px; background-color: #e2e6ea;'>Try again</a>
      </div>";
    }
}
?>
