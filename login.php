<?php
// Show errors during development (remove later for production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session only once
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include your database configuration
require_once 'config/db_config.php';

// Only handle form submission via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Prepare SQL to check if the user exists
    $stmt = $conn->prepare("SELECT id, firstname, lastname, email, password FROM students WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {
            // Store user info in session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['firstname'] = $user['firstname'];
            $_SESSION['lastname'] = $user['lastname'];
            $_SESSION['email'] = $user['email'];

            // Redirect to dashboard
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<p style='color:red;'>Invalid password.</p>";
        }
    } else {
        echo "<p style='color:red;'>No account found with that email.</p>";
    }

    $stmt->close();
    $conn->close();
}
?>

