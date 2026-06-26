<?php 
include "connect.php";

// inserting data inside database
if(isset($_POST['submit'])){
   $username=$_POST['username'];
   $email=$_POST['email'];
   $mobile=$_POST['mobile'];
   $password=$_POST['password'];

   // insert query
   $sql="insert into `phpcrud` (username,email,mobile,password)
   values ('$username','$email','$mobile','$password')";
   $result=mysqli_query($connection,$sql);
   if($result){
    // use header to switch directly to the nxt page(display.php)
   header('location:display.php');
   }else{
     echo die("data not inserted"); // die is use to stop the program
     // like if the connection fails, php stops and display the error message
   };
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MY FIRST PHP PROJECT</title>
</head>
<style>
    form{
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    input{
        width: 300px;
        padding: 20px;
    }
    button{
        width: 200px;
        padding: 15px;
        background:green;
        color: white;
    }
</style>
<body>

    <h1>PHP FORM</h1>
    <a href="display.php">View data</a>
    <form  method="post">
        <input type="text" name="username" placeholder="Enter your name" required autocomplete="off">
        <input type="email" name="email" placeholder="Enter your email" required autocomplete="off">
         <input type="tel" name="mobile" placeholder="Enter your mobile no" required autocomplete="off">
         <input type="password" name="password"  placeholder="Enter your password" required autocomplete="off">
        <button type="submit" name="submit">Submit</button>
    </form>
</body>
</html>