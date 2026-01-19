<?php 
session_start();
$error=$_SESSION['error'] ?? '';
unset($_SESSION['error']);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal Registration</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>Welcome to Student Portal!</h2>
        <h3>Student Registration</h3>

        <form action="process-registration.php" method="POST">

            <label for="firstName">First Name</label>
            <input type="text" id="firstName" name="first-name" placeholder="Enter your first name" required>

            <label for="last-name">Last Name</label>
            <input type="text" id="lastName" name="last-name" placeholder="Enter your last name" required>

            <label for="email">Student Email</label>
            <input type="email" id="email" name="email" placeholder="Enter your student email" required>






            <label for="reg-number">Registration Number</label>
            <input type="text" id="reg-number" name="reg-number" placeholder="Enter your registration number" required>

            <label for="course-code">Course Code</label>
            <input type="text" id="course-code" name="course-code" placeholder="Enter your course code" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>

            <label for="confirm-password">Confirm Password</label>
            <input type="password" id="confirm-password" name="confirm-password" placeholder="Confirm your password" required>

            <?php if ($error): ?>
                <div class="error">
                    <?=htmlspecialchars($error)?>
                </div>
            <?php endif; ?>



            <button type="submit">Register</button>

           

        </form>
        <button class="login"><a href="login.php">Login instead!</a></button>
    </div>
</body>
</html>
