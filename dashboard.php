<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?unauthorized=1");
    exit();
}

// Get student name from session
$student_name = isset($_SESSION['firstname'])
    ? htmlspecialchars($_SESSION['firstname'] . ' ' . $_SESSION['lastname'])
    : 'Student';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reosites LMS - Dashboard</title>
  <link rel="stylesheet" href="assets/css/dashboard.css" />
  <link rel="icon" type="image/png" href="assets/img/favicon.png">
</head>
<body>

  <div class="dashboard-container">

    <!-- Sidebar -->
    <aside class="sidebar">
      <div>
        <div class="logo">
          <img src="assets/img/logo.png" alt="Logo" />
        </div>
        <nav>
          <ul>
            <li><a href="#" class="active">Dashboard</a></li>
            <li><a href="#">My Courses</a></li>
            <li><a href="#">Assignments</a></li>
            <li><a href="#">Grades</a></li>
            <li><a href="#">Support</a></li>
          </ul>
        </nav>
      </div>
      <a href="logout.php" class="logout">Logout</a>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <div class="topbar">
        <h1>Welcome, <?php echo $student_name; ?></h1>
        <p>Your learning journey starts here.</p>
      </div>

      <!-- Profile Snapshot -->
      <div class="profile-snapshot">
        <p><strong>Name:</strong> <?php echo $student_name; ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['email']); ?></p>
        <p><strong>Member Since:</strong> <?php echo date("F Y"); ?></p>
        <p class="datetime-display">Today is <?php echo date("l, F j, Y — g:i A"); ?></p>
      </div>

      <!-- Dashboard Cards -->
      <section class="cards">
        <div class="card">
          <h3>Total Courses</h3>
          <p>05</p>
        </div>
        <div class="card">
          <h3>Completed Lessons</h3>
          <p>12</p>
        </div>
        <div class="card">
          <h3>Pending Tasks</h3>
          <p>03</p>
        </div>
        <div class="card">
          <h3>Achievements</h3>
          <p>2 Badges</p>
        </div>
      </section>

      <!-- Progress Section -->
      <div class="progress-section">
        <p>Course Progress</p>
        <div class="progress-bar">
          <div class="progress-fill" style="width: 60%;"></div>
        </div>
      </div>

      <!-- Quick Links -->
      <section class="quick-links">
        <h3>Quick Access</h3>
        <ul>
          <li><a href="#">My Profile</a></li>
          <li><a href="#">Course Library</a></li>
          <li><a href="#">Settings</a></li>
        </ul>
      </section>

      <footer class="footer">
        © <?php echo date("Y"); ?> Reosites LMS — All Rights Reserved.
      </footer>
    </main>
  </div>
</body>
</html>
