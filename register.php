<?php
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Check if username or email already exists
    $query = "SELECT * FROM users WHERE email = '$email' OR username = '$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        echo "Email or Username already exists. Please use another one.";
    } else {
        // Validate username
        if (!preg_match("/^[a-zA-Z0-9]{5,}$/", $username)) {
            echo "Username must be at least 5 characters and contain only letters and numbers.";
            exit();
        }

        // Validate password
        if (!preg_match("/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/", $password)) {
            echo "Password must be at least 8 characters, include one uppercase, one lowercase, one number, and one special character.";
            exit();
        }

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert new user
        $query = "INSERT INTO users (name, email, username, password, role) VALUES ('$name', '$email', '$username', '$hashedPassword', '$role')";
        if (mysqli_query($conn, $query)) {
            echo "Registration successful. <a href='login.html'>Click here to login.</a>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>
