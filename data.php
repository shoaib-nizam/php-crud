<?php

        include 'connection.php';
        $name =  $_POST['name'];
        $email =  $_POST['email'];

       $query = "INSERT INTO users(name,email)
           VALUES('$name','$email') ";

        $run =  mysqli_query($con,$query);

        if($run){
                echo "Data Inserted";
        }else{
            echo "Data Not Inserted";
        }
?>