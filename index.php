<?php 
session_start();


if (!isset($_SESSION['username'])) {
  	$_SESSION['msg'] = "You must log in first";
  	header('location: login.php');
    exit();
}


if (isset($_GET['logout'])) {
  	session_destroy();
  	unset($_SESSION['username']);
  	header("location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Task 2</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<div class="header">
	<h2>User Dashboard</h2>
</div>
<div class="content">
  	<?php if (isset($_SESSION['success'])) : ?>
      <div class="error success" >
        <h3>
          <?php 
          	echo $_SESSION['success']; 
          	unset($_SESSION['success']);
          ?>
        </h3>
      </div>
  	<?php endif ?>

    <?php  if (isset($_SESSION['username'])) : ?>
    	<p>Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>
    	<p>This is a protected page. Your login session is active.</p>
    	<p> <a href="index.php?logout='1'" style="color: red;">Log out</a> </p>
    <?php endif ?>
</div>
</body>
</html>