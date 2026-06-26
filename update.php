<?php
include 'connect.php';

// update query
if(isset($_POST['update_btn'])){
   $data_id=$_POST['data_id'];
   $username=$_POST['username'];
   $email=$_POST['email'];
   $mobile=$_POST['mobile'];
   $password=$_POST['password'];

   $sql="update `phpcrud` set username='$username',email='$email', mobile='$mobile', password='$password' where id=$data_id";
   $result=mysqli_query($connection,$sql);
   if($result){
    header('location:display.php');
   }else die("Error in updating data");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update data project</title>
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
    <h1>Update Data</h1>
    <a href="display.php">view data</a>
    <?php

    if(isset($_GET['edit'])){
        $edit_id=$_GET['edit'];
        $get_data=mysqli_query($connection, "Select * from `phpcrud` where id=$edit_id");
        if(mysqli_num_rows($get_data)>0){
            $fetch_data=mysqli_fetch_assoc($get_data);
            ?>
<form  method="post">
    <input type="hidden" name="data_id" value="<?php echo $fetch_data['id']?>">
        <input type="text" name="username" value="<?php echo $fetch_data['username']?>" required autocomplete="off">
        <input type="email" name="email" value="<?php echo $fetch_data['email']?>"  required autocomplete="off">
         <input type="tel" name="mobile" value="<?php echo $fetch_data['mobile']?>" required autocomplete="off">
         <input type="password" name="password" value="<?php echo $fetch_data['password']?>" required autocomplete="off">
        <button type="submit" name="update_btn" value="update">Update</button>
    </form>
            <?php
        }
    }
    ?>
     
</body>
</html>