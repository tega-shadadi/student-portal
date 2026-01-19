<?php

session_start();

$db='student';
$dbpassword='';
$host='localhost';
$user='root';

$password=$_POST['password'];
$email=$_POST['email'];

$con=mysqli_connect($host,$user, $dbpassword, $db);

if (!$con){
  exit('Could not connect because: '.mysqli_connect_error());
}

if(!isset($password, $email)){
  exit('Please input password or email!');
}

if(empty($password) || empty($email)){
  exit('Please input password or email!');
}

if(!filter_var($email,FILTER_VALIDATE_EMAIL)){

  $_SESSION['email error']='email not valid!';
  header('Location:login.php');
  exit;
}

if($stmt=$con->prepare('SELECT id,password,first_name,last_name,course_code,reg_number FROM accounts WHERE email= ?')){
  $stmt->bind_param('s',$email);
  $stmt->execute();
  $stmt->store_result();
  $stmt->bind_result($id, $passwordHash,$first, $last, $course_code, $reg_number);
  $stmt->fetch();

  if($stmt->num_rows()>0){

    if(password_verify($password, $passwordHash)){
     
     session_regenerate_id();
     $_SESSION['loggedIn']=TRUE;
     $_SESSION['id']=$id;
     $_SESSION['first name']=$first;
     $_SESSION['last name']=$last;
     $_SESSION['course code']=$course_code;
     $_SESSION['email']=$email;
     $_SESSION['reg_number']=$reg_number;
     header('Location: home.php');

    }
    else{
      $_SESSION['password error']='Wrong password!';
      header('Location:login.php');
      exit;
    }

  }
  else{
    $_SESSION['user error'] = 'User does not exist';
    header('Location:login.php');
    exit;
  }
}
else{
  exit('Database error: '.mysqli_connect_error());
}


?>