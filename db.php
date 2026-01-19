<?php

$db='student';
$dbpassword='';
$host='localhost';
$user='root';

$con=mysqli_connect($host,$user, $dbpassword, $db);

if (!$con){
  exit('Could not connect because: '.mysqli_connect_error());
}