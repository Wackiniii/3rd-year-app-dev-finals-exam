<?php
// --------------------------------------------
// ADMIN DASHBOARD
// Allows the System Administrator to manage
// Barangay Officials and verify/suspend residents
// accounts.
// --------------------------------------------

require_once 'core/dbConfig.php';
require_once 'core/validation.php';
require_once 'core/models.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

$profile = getAccountProfile($pdo, $_SESSION['user_id'], $_SESSION['role']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGOS Account Setting</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <a href="index.php">Return to Dashboard</a>

    <?php if (isset($_SESSION['message'])) {?>
		<h1 class="wrap-background"><?php echo $_SESSION['message']; ?></h1>
	<?php } unset($_SESSION['message']); ?>

    <!-- ------------------------------------------------ -->
    <!--                 PROFILE DETAILS                  -->
    <!-- ------------------------------------------------ -->
     <form class="center-form" action="core/handleForms.php" method="POST">
        <h1>Account Setting:</h1>
        <p>Full Name: <?php echo $profile['full_name'];?></p>
        <p>Role: <?php echo $_SESSION['role'];?></p>
        <?php if (isset($profile['address'])) { ?>
            <p>Registered Address: <?php echo $profile['address'];?></p>
        <?php } ?>
        <br>
        <p>
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="<?php echo $profile['email']; ?>" required>
        </p>
        <p>
            <label for="contact_number">Contact Number (11 digits)</label>
            <input type="text" id="contact_number" name="contact_number" value="<?php echo $profile['contact_number']; ?>" required maxlength="11">
        </p>
        <p>
            <label for="new_password">Change Password (Leave blank to keep current password)</label>
            <input type="password" id="new_password" name="new_password" placeholder="Enter your new password">
        </p>
        <p>
            <label for="confirm_password">Confirm New Password</label><br>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="Enter your new password again">
            <button class="style-button" type="button" id="toggle" aria-pressed="false">Show</button>   
        </p>
        <p>
            <input type="submit" name="updateProfileBtn" value="Save Profile Changes">
        </p>
     </form>
</body>
<script>
    const passwordInput = document.getElementById('new_password');
	const confirmInput = document.getElementById('confirm_password');
    const btn   = document.getElementById('toggle');
    
    btn.addEventListener('click', () => {
		const show = passwordInput.type === 'password';
		passwordInput.type = show ? 'text' : 'password';
		confirmInput.type = show ? 'text' : 'password';
		btn.textContent = show ? 'Hide' : 'Show';
		btn.setAttribute('aria-pressed', show);
    });   
</script>
</html>