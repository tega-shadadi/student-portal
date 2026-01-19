<?php 

  session_start();
  if(!isset($_SESSION['loggedIn']) || $_SESSION['loggedIn']!==TRUE){
    header('Location:login.php');
  }

     $first=$_SESSION['first name'];
     $last=$_SESSION['last name'];
     $course_code=$_SESSION['course code'];
     $email=$_SESSION['email'];
     $reg_number=$_SESSION['reg_number'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Profile | Student Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <h2 class="logo">Student Portal</h2>
        <nav>
            <a href="home.php">Dashboard</a>
            <a href="profile.php" class="active">Profile</a>
            <a href="#">Courses</a>
            <a href="#">Results</a>
            <a href="#">Fees</a>
            <a href="#">Timetable</a>
            <a href="logout.php" class="logout">Logout</a>
        </nav>
    </aside>

    <!-- MAIN -->
    <div class="main">

        <!-- TOPBAR -->
        <header class="topbar">
            <div>
                <h3>Student Profile</h3>
                <p>View and manage your information</p>
            </div>
            <div class="student-info">
                <span>Reg No: <?=htmlspecialchars($reg_number)?></span>
            </div>
        </header>

        <!-- PROFILE CARD -->
        <section class="profile-card">
            <div class="profile-header">
                <div class="avatar">TS</div>
                <div>
                    <h2> <span><?=htmlspecialchars(ucwords($first))?></span> <span><?=htmlspecialchars(ucwords($last))?></span> </h2>
                    <p><?=htmlspecialchars($course_code)?></p>
                </div>
                <a href="#" class="edit-btn">Edit Profile</a>
            </div>

            <!-- DETAILS -->
            <div class="profile-details">
                <div class="detail">
                    <span>First Name: </span>
                    <p><?=htmlspecialchars(ucwords($first))?></p>
                </div>
                <div class="detail">
                    <span>Last Name: </span>
                    <p><?=htmlspecialchars(ucwords($last))?></p>
                </div>
                <div class="detail">
                    <span>Email:</span>
                    <p><?=htmlspecialchars($email)?></p>
                </div>
                <div class="detail">
                    <span>Registration Number: </span>
                    <p><?=htmlspecialchars($reg_number)?></p>
                </div>
                <div class="detail">
                    <span>Course Code: </span>
                    <p><?=htmlspecialchars($course_code)?></p>
                </div>
                
           
                <div class="detail">
                    <span>Status</span>
                    <p class="status active">Active</p>
                </div>
            </div>
        </section>

    </div>
</div>

</body>
</html>
