<?php
          include 'connection.php';
            $id =  $_GET['updateid'];

            $query =  "SELECT * FROM users WHERE id = '$id'";

            $run =  mysqli_query($con,$query);

            $row =  mysqli_fetch_assoc($run);

            $name =  $row['name'];
            $email =  $row['email'];

          if(isset($_POST['submit'])){
               $name =  $_POST['uname'];
               $email = $_POST['uemail'];
 $query = "UPDATE users SET name = '$name' , email = '$email'  WHERE id = '$id'";
          $run = mysqli_query($con,$query);
          if($run){
            header('location:dashboard.php');
          }else{
            echo "Data Not Updated";
          }
          }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="#" method="POST">
        <input type="text" placeholder="Update name" name="uname" value="<?php echo $name ?>"><br>
        <input type="email" placeholder="Update email" name="uemail" value="<?php echo $email ?>"><br>
        <input type="password" placeholder="Update password" name="upassword"><br>
        <input type="submit" value="Update" name="submit">
    </form>
</body>
</html>