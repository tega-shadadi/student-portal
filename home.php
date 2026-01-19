<?php

session_start();

if(!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn']!==TRUE ){
  header('Location:login.php');
  exit;
}

$first = $_SESSION['first name'];
$reg_number=$_SESSION['reg_number'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Portal | Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <h2 class="logo">Student Portal</h2>
        <nav>
            <a href="home.php" class="active">Dashboard</a>
            <a href="profile.php">Profile</a>
            <a href="course-units.php">Courses</a>
            <a href="results.php">Results</a>
            <a href="fees.php">Fees</a>
            <a href="timetable.php">Timetable</a>
            <a href="logout.php" class="logout">Logout</a>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="main">

        <!-- TOP BAR -->
        <header class="topbar">
            <div>
                <h3>Dashboard</h3>
                <p>Welcome back, <strong> <?=htmlspecialchars(ucwords($first)) ?> </strong></p>
            </div>
            <div class="student-info">
                <span>Reg No: <?=htmlspecialchars($reg_number)?></span>
            </div>
        </header>

        <!-- STATS -->
        <section class="stats">
            <div class="stat-card">
                <h4>Registered Courses</h4>
                <p>6</p>
            </div>
            <div class="stat-card">
                <h4>Current GPA</h4>
                <p>3.45</p>
            </div>
            <div class="stat-card">
                <h4>Fees Balance</h4>
                <p>UGX 850,000</p>
            </div>
            <div class="stat-card">
                <h4>Academic Year</h4>
                <p>2025/2026</p>
            </div>
        </section>

        <!-- CONTENT GRID -->
        <section class="content-grid">

            <!-- ANNOUNCEMENTS -->
            <div class="panel">
                <h4>Announcements</h4>
                <ul class="list">
                    <li>📢 Semester II lectures start next Monday</li>
                    <li>📢 Deadline for fees payment is 30th March</li>
                    <li>📢 Results for Semester I are out</li>
                </ul>
            </div>

            <!-- RECENT RESULTS -->
            <div class="panel">
                <h4>Recent Results</h4>
                <table>
                    <tr>
                        <th>Course</th>
                        <th>Grade</th>
                    </tr>
                    <tr>
                        <td>CSC 2101</td>
                        <td>A</td>
                    </tr>
                    <tr>
                        <td>MIT 2202</td>
                        <td>B+</td>
                    </tr>
                    <tr>
                        <td>STA 2301</td>
                        <td>B</td>
                    </tr>
                </table>
            </div>

        </section>

    </div>
</div>

</body>
</html>
