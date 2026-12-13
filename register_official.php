<?php
// --------------------------------------------
// REGISTER BARANGAY OFFICIAL ACCOUNT
// Allows the System Administrator to add new
// Barangay Officials accounts.
// --------------------------------------------
require_once 'core/dbConfig.php';
require_once 'core/validation.php';
requireRole('admin');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGOS Register Official Form</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <a href="admin_dashboard.php">Return to Dashboard</a>

    <?php if (isset($_SESSION['message'])) { ?>
	    <h1 class="wrap-background"><?php echo $_SESSION['message']; ?></h1>
	<?php } unset($_SESSION['message']); ?>

    <form class="center-form" action="core/handleForms.php" method="POST">
		<h1>Add New Barangay Official Account</h1>
		<p>
			<label for="official_name">Full Name</label> 
			<input type="text" name="official_name" placeholder="Joaquin Iñigo Padilla">
		</p>
		<p>
			<label for="official_contact">Contact Number</label> 
			<input type="text" name="official_contact" pattern="09[0-9]{9}" placeholder="09123456789">
		</p>
		<p>
			<label for="official_email">Email</label> 
			<input type="email" name="official_email" placeholder="joaquin123@gmail.com">
		</p>
		<p>
			<label for="official_password">Temporary Password</label> 
			<input type="password" name="official_password" placeholder="Enter your password">
            <input type="submit" name="insertOfficialBtn">
			<input class="style-button" type="reset" value="Reset">
		</p>
	</form>
</body>
</html>