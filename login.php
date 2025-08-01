<?php

session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<h1>Login Form</h1>
    <form action="#" method="POST">
        <input type="text" placeholder="Enter Name" name="name"><br>
        <input type="email" placeholder="Enter Email" name="email"><br>
        <input type="submit" value="insert" name="login">
    </form>
    

<?php

    include 'connection.php';

    if(isset($_POST['login'])){

    $name =  $_POST['name'];
    $email = $_POST['email'];

    $query =  "SELECT * FROM users WHERE name = '$name' && email = '$email' ";

         $run =   mysqli_query($con,$query);

         $total =  mysqli_num_rows($run);

        //  echo $total;

        if($total == 1){

            $_SESSION['user'] = $name;
                header('location:dashboard.php');
        }else{
            echo "Log in Failed";
        }

    }

   


?>

</body>
</html>