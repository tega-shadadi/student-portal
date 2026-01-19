<?php 

session_start();

$host='localhost';
$user='root';
$db='student';
$dbpassword='';

$first = $_POST['first-name'];
$last = $_POST['last-name'];
$email = $_POST['email'];
$password= $_POST['password'];
$confirm_password= $_POST['confirm-password'];
$course_code= strtoupper($_POST['course-code']);
$reg_number= strtoupper($_POST['reg-number']);


$con = mysqli_connect($host, $user,$dbpassword, $db  );

if (!$con){
  exit ('Cant connect to db'. mysqli_connect_error());
}

if(!isset($first,$last,$email,$reg_number,$course_code,$password,$confirm_password)){
  exit('Please complete Registration form!');
}

if(empty($first) ||empty($last) ||empty($email) ||empty($reg_number) ||empty($course_code) ||empty($password) ||empty($confirm_password) ){
  exit('Please complete Registration form!');
}

if(!filter_var($email, FILTER_VALIDATE_EMAIL)){

  $_SESSION['error']='Email not valid!';
  header('Location:registration.php');
  exit;
}

if(!preg_match('/^[a-zA-Z ]+$/', $first)){

  $_SESSION['error']='Please names should only be alphabetical characters';
  header('Location:registration.php');
  exit;
}

if(!preg_match('/^[a-zA-Z ]+$/', $last)){
  exit('Please names should only be alphabetical characters');
}

if($_POST['password']!==$_POST['confirm-password']){
  $_SESSION['error']="password should be the same as confirm password!";
  header('Location:registration.php');
  exit;
}

if (strlen($_POST['password'])<5 || strlen($_POST['password'])>20){
  $_SESSION['error']='password should not be less than 5 characters or greater than 8 characters!';
  header('Location:registration.php');
  exit;
}

if($stmt= $con->prepare("SELECT id FROM accounts WHERE email =? or (first_name =? AND last_name=?)")){
  $stmt->bind_param('sss',$_POST['email'],$_POST['first_name'],$_POST['last_name'] );
  $stmt->execute();
  $stmt->store_result();
  if ($stmt->num_rows()>0){
    $_SESSION['error']='User names or email are already taken!';
    header('Location:registration.php');
    exit;
  }
  else{
    $registered=date('Y-m-d H:i:s');
    $hashed_password=password_hash($password,PASSWORD_DEFAULT);

    if($stmt= $con->prepare('INSERT INTO accounts(first_name,last_name,email,reg_number,course_code,password,registered) VALUES(?,?,?,?,?,?,?)')){

      $stmt->bind_param('sssssss',$first,$last,$email,$reg_number,$course_code,$hashed_password,$registered);
      $stmt->execute();
      header('Location:login.php');
      

    
    }
    else{
      exit('Database error: '. $stmt->error);
    }
    
  }
}
else{
  echo 'Database error :'. $stmt->error;
}
$con->close();
?>