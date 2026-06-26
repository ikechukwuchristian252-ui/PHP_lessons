<?php

// connecting to your database
$connection=mysqli_connect('localhost', 'root', '','php_crud');
if(!$connection){
    echo "connection not successful";
}
?>