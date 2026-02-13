<?php
$valid_username="sneka";
$valid_password="pass123";
if($_SERVER['REQUEST_METHOD']=='POST')
{
   $username=$_POST['username'];
   $password=$_POST['password'];


   if($username===$valid_username && $password===$valid_password)
   {
      echo"<h2>Login successful! Welcome, $username.</h2>";
   }
   else
   {
      echo"<h2 style='color:red;'>Invalid username or password.</h2>";
   }
}
?>