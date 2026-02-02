<?php
 include 'config.php';
 $result= mysqli_query($db, "Select * from tbl_users");
    
     if (isset($_POST['Submit'])) {
            $username = $_POST['username'];
            $name = $_POST['name'];
            $password = $_POST['password'];
        
            if (empty($username) || empty($name) || empty($password)) {
                echo "All fields are required.";
            }
            else { 
                $sql = "INSERT INTO tbl_users (Username, Password, Name) VALUES ('$username', '$password', '$name')";
            mysqli_query($db, $sql);
            header('location: index.php');
            }     
      }
?>