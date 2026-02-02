<?php
include 'server.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>      
    <meta charset="UTF-8">
    <title>Registration Page</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@latest/css/pico.min.css">

</head>
<body> <br>
<div class="container mt-5">
    <h2 class="mb-4">Registration</h2>
  <form action="server.php" method="POST">

    <div class="form-group">
      <label>Username</label>
      <input type="text" name="username" class="form-control" placeholder="Enter your Username">
    </div>  

    <div class="form-group">
      <label>Name</label>
      <input type="text" name="name" class="form-control" placeholder="Enter your Name">
    </div>  

    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" class="form-control" placeholder="Enter your Password">    
    </div>

    <br>
    <div class = "d-flex flex-row-reverse">
      <input type="submit" name="Submit" class="btn btn-outline-success" value="Register">
      <input type="submit" name = "Cancel" class="btn btn-outline-danger mx-2" value="Cancel">
    </div>
  </form>
</div>
</body>
</html>
    