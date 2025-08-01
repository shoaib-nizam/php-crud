<?php

session_start();

echo "Welcome" . " " . $_SESSION['user'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
  <div class="container">

  <div class="row mb-3">
    <div class="col-6">
      <input class="form-control" type="text" placeholder="Search" name="search">
    </div>
  </div>


    <div class="row">
      <div class="col-6">
        <table class="table">
            <tr>
              <td>ID</td>
              <td>NAME</td>
              <td>Email</td>
              <td>Delete</td>
              <td>Update</td>
            </tr>

            <?php
include 'connection.php';

$user_profile =  $_SESSION['user'];

if($user_profile == true){

}else{
  header('location:login.php');
}

  $query =  "SELECT * from users";

   $run =  mysqli_query($con,$query);

   while($row =  mysqli_fetch_assoc($run)){
         $id =  $row['id'];
         $name =  $row['name'];
          $email =  $row['email'];
   
echo '  <tr>
              <td>'.$id.'</td>
              <td>'.$name.'</td>
              <td>'.$email.'</td>
              <td><a href="delete.php?deleteid='.$id.'" class="btn btn-danger">Delete</a></td>
              <td><a href="update.php?updateid='.$id.'" class="btn btn-info">Update</a></td>
              </tr> ';
   
?>

          

            <?php
   }
            ?>
        </table>
      </div>
    </div>
  </div>

  <a href="logout.php" class="btn btn-danger">Logout</a>


  <script src="jquery/jquery.js"></script>
   
  <script>

  </script>
</body>
</html>