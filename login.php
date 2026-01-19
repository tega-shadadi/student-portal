<?php

session_start();
if(isset($_SESSION['loggedIn'])){
  header('Location:home.php');
}
$password_error=$_SESSION['password error'] ?? '';
$user_error=$_SESSION['user error'] ?? '';
$email_error =$_SESSION['email error'] ?? '';

unset($_SESSION['password error']);
unset($_SESSION['user error']);
unset($_SESSION['email error'])

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal Login</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>Welcome to Student Portal!</h2>
        <h3>Student Login</h3>

        <form action="authenticate.php" method="POST">
            <label for="email">Student Email / Registration Number</label>
            <input 
                type="text" 
                id="email" 
                name="email" 
                placeholder="Enter email or registration number"
                required
            >
            <?php if ($user_error): ?>
                <div class="error">
                    <?=htmlspecialchars($user_error)?>
                </div>
            <?php elseif($email_error): ?>
                <div class="error">
                    <?=htmlspecialchars($email_error)?>
                </div>
            <?php endif; ?>
            

            <label for="password">Password</label>
            <input 
                type="password" 
                id="password" 
                name="password" 
                placeholder="Enter your password"
                required
            >

            <?php if($password_error): ?>
                <div class="error">
                    <?=htmlspecialchars($password_error)?>
                </div>
            <?php endif; ?>

            <button type="submit">Login</button>
        </form>

        <p class="register-link">
            Don’t have an account?
            <a href="registration.php">Register here</a>
        </p>
    </div>
</body>
</html>
