<?php

// connecting to database
$conn = mysqli_connect('localhost','root','','php_crud');// this means connecting my PHP file to mySQL database called php_crud using root user on my local cpmputer
if(!$conn){
    die("connection failed:" . mysqli_connect_error());
}
?>