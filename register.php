<?php
// Show all errors during development (remove on production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

// Start session only once
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database configuration
require_once 'config/db_config.php';

// Make sure the form is submitted via POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.html");
    exit();
}

// Capture form data safely
$firstname = trim($_POST['firstname'] ?? '');
$lastname  = trim($_POST['lastname'] ?? '');
$gender    = trim($_POST['gender'] ?? '');
$dob       = trim($_POST['dob'] ?? '');
$email     = trim($_POST['email'] ?? '');
$password_raw = $_POST['password'] ?? '';

// Validate required fields
if (empty($firstname) || empty($lastname) || empty($email) || empty($password_raw)) {
    echo "<p style='color:red;'>Please fill in all required fields.</p>";
    exit();
}

// Check if email already exists
$check_stmt = $conn->prepare("SELECT id FROM students WHERE email = ?");
$check_stmt->bind_param("s", $email);
$check_stmt->execute();
$check_stmt->store_result();

if ($check_stmt->num_rows > 0) {
    echo "<p style='color:red;'>A user with this email already exists.</p>";
    $check_stmt->close();
    $conn->close();
    exit();
}
$check_stmt->close();

// Hash the password securely
$password_hashed = password_hash($password_raw, PASSWORD_DEFAULT);

// Insert new user into database
$stmt = $conn->prepare("INSERT INTO students (firstname, lastname, gender, dob, email, password) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $firstname, $lastname, $gender, $dob, $email, $password_hashed);

if ($stmt->execute()) {
    // Redirect to login page after successful registration
    header("Location: login.html?registered=1");
    exit();

} else {
    echo "<p style='color:red;'>Error: " . htmlspecialchars($stmt->error) . "</p>";
}

// Close connections
$stmt->close();
$conn->close();
?>
