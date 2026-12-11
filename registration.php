<?php 
// --------------------------------------------
// REGISTRATION PAGE
// Allows Residents to register and create account 
// to the system which will be approved by the
// administrator.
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
    <title>AGOS Registration Page</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="center-body">
    <?php if (isset($_SESSION['message'])) { ?>
		<h1 class="wrap-background"><?php echo $_SESSION['message']; ?></h1>
	<?php } unset($_SESSION['message']); ?>

    
    <form class="center-form" action="core/handleForms.php" method="POST">
        <h1>AGOS Resident Registration Form</h1>
        <p>
            <label for="full_name">Full Name</label><br>
            <input type="text" name="full_name" value="<?php echo htmlspecialchars($_SESSION['old']['full_name'] ?? ''); ?>" placeholder="Joaquin Iñigo Padilla">
        </p>
        <p>
            <label for="contact_number">Contact Number</label><br>
            <input type="text" name="contact_number" value="<?php echo htmlspecialchars($_SESSION['old']['contact_number'] ?? ''); ?>" pattern="09[0-9]{9}" placeholder="09123456789">
        </p>
        <p>
            <label for="address">Barangay Street / Purok Address</label><br>
            <input type="text" name="address" value="<?php echo htmlspecialchars($_SESSION['old']['address'] ?? ''); ?>" placeholder="Blk 3 Lot 14 Parkdale 2, Anabu 1-A">
        </p>
        <p>
            <label for="email">Email</label><br>
            <input type="email" name="email" value="<?php echo htmlspecialchars($_SESSION['old']['email'] ?? ''); ?>"  placeholder="joaquin123@gmail.com">
        </p>
        <p>
            <label for="password">Password</label><br>
            <input type="password" name="password" id="password" placeholder="Enter your password">
        </p>
        <p>
            <label for="confirm_password">Confirm Password</label><br>
            <input type="password" name="confirm_password" id="confirm_password" placeholder="Enter your password again">  
            <!-- <button type="button" id="toggle" aria-pressed="false">Show</button>    -->
        </p>
        <p class="center-text">
            <input type="submit" name="registerBtn" value="Register">
        </p>
        <?php unset($_SESSION['old']); ?>
	</form>
	<p>Already have an account?<a href="login.php"> Login Account</a></p>
</body>

<!-- <script>
    const passwordInput = document.getElementById('password');
	const confirmInput = document.getElementById('confirm_password');
    const btn   = document.getElementById('toggle');
    
    btn.addEventListener('click', () => {
		const show = passwordInput.type === 'password';
		passwordInput.type = show ? 'text' : 'password';
		confirmInput.type = show ? 'text' : 'password';
		btn.textContent = show ? 'Hide' : 'Show';
		btn.setAttribute('aria-pressed', show);
    });   

    not sure yet
</script> -->
</html>