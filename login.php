<?php 
// --------------------------------------------
// LOGIN PAGE
// Allows Residents, Officials, and Admin to
// login which will redirect them to index.php
// --------------------------------------------

require_once 'core/dbConfig.php';
require_once 'core/validation.php';
redirectIfAuthenticated();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGOS Login Page</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="center-body">
     <?php if (isset($_SESSION['message'])) { ?>
		<h1 class="wrap-background"><?php echo $_SESSION['message']; ?></h1>
	<?php } unset($_SESSION['message']); ?>

    <form class="center-form" action="core/handleForms.php" method="POST">
        <h1>AGOS Login Form</h1>
		<p>
			<label for="email">Email</label><br>
			<input type="email" name="email" placeholder="joaquin123@gmail.com">
		</p>
		<p>
			<label for="password">Password</label><br>
			<input type="password" name="password" id="password" placeholder="Enter your password">
		</p>
        <p>
            <input type="submit" name="loginBtn" value="Login">
        </p>
	</form>
    <p>Don't have an account yet?<a href="registration.php"> Create Account</a></p>
</body>
</html>