<?php 
// server.php  (connection and logic)
include('server.php');
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login - Task 2</title>
  <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
  <div class="header">
  	<h2>Log In</h2>
  </div>
	 
  <form method="post" action="login.php">
  
    <?php include('errors.php'); ?>

  	<div class="input-group">
  	  <label>Username/Email</label>
  	  <input type="text" name="username" >
  	</div>
  	<div class="input-group">
  	  <label>Password</label>
  	  <input type="password" name="password">
  	</div>
  	<div class="input-group">
  	  <button type="submit" class="btn" name="login_user">Log In</button>
  	</div>
  	<p>
  		Not yet a member? <a href="register.php">Sign up</a>
  	</p>
  </form>
</body>
</html>