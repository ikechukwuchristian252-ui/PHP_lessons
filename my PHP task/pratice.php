<?php
include "connect2.php"; // linking to connect2.php file using include

$sql = "SELECT * FROM phplogin"; // select all data from phplogin table
$result = mysqli_query($conn, $sql); // execute the query and store the result in $result variable
// inserting data to database
if(isset($_POST['login'])){ // check if the login button is clicked
    $_email=$_POST['email']; // get the email from the form
    $_password=$_POST['password']; // get the password from the form
    // insert email & password into the phplogin
    $sql ="insert into `phplogin` (email, password) 
    values ('$_email','$_password')"; // execute the query and store the result in $result variable
    $result=mysqli_query($conn,$sql); // execute the query and store the result in $result variable
    if($result){ // check if the query is successful
        header('location:landingpage.php'); // redirect to landingpage.php page
    }else{
        die("data not inserted"); // die is use to stop the program
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP practice</title>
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
    <h1>Login Page</h1>
    <form  method="post">
        <input type="email" name="email" placeholder="Enter your email" required autocomplete="off">
         <input type="password" name="password"  placeholder="Enter your password" required autocomplete="off">
        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>