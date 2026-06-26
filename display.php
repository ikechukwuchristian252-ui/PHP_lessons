<?php
include 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DISPLAY DATA</title>
</head>
<style>
    th,
    td{
        border: 1px double #000;
        padding: 6px;
    }
</style>
<body>
    <a href="index.php">back</a>
    <h1>Display Data</h1>
    <?php
    $display_data=mysqli_query($connection, "select * from `phpcrud`" );
    $num=1;
   if(mysqli_num_rows($display_data)>0){
    echo "
     <table>
        <thead>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Password</th>
            <th>Operations</th>
        </thead>
        <tbody>";
       while($row=mysqli_fetch_assoc($display_data)){
        ?>
   <tr>
                <td><?php echo $num;?></td>
                <td><?php echo $row['username']?></td>
                <td><?php echo $row['email']?></td>
                <td><?php echo $row['mobile']?></td>
                <td><?php echo $row['password']?></td>
                <td>
                    <a href="delete.php?delete=<?php echo $row['id']?>" onclick="return confirm('Are you want to delete this data?');">Delete</a>
                    <a href="update.php?edit=<?php echo $row['id']?>">Edit</a>
                </td>
            </tr>
    <?php
    $num++;
       }
   }else{
    echo "<div>No data</div>";
   }; 
    ?>
  
         
        </tbody>
    </table>
</body>
</html>