<?php
// --------------------------------------------
// POST NEW ADVISORY ANNOUNCEMENT
// Allows the Barangay Officials to post advisories
// --------------------------------------------
require_once 'core/dbConfig.php';
require_once 'core/validation.php';

requireRole('official');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGOS POST ANNOUNCEMENT</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <a href="official_dashboard.php">Return to Dashboard</a>

    <?php if (isset($_SESSION['message'])) { ?>
		<h1 class="wrap-background"><?php echo $_SESSION['message']; ?></h1>
	<?php } unset($_SESSION['message']); ?>

    <form class="center-form" action="core/handleForms.php" method="POST">
        <h1>Post Barangay Announcement / Flood Advisory</h1>
        <p>
            <label for="title">Announcement Title (max 64 chars)</label><br>
            <input type="text" id="title" name="title" required maxlength="64" placeholder="e.g. Heavy Rainfall & Drainage Maintenance Notice">
        </p>
        <p>
            <label for="type">Advisory Type</label><br>
                <select id="type" name="type" required>
                    <option value="flood_warning">Flood Warning</option>
                    <option value="weather_alert">Weather Alert</option>
                    <option value="maintenance">Drainage Maintenance</option>
                </select>
        </p>
        <p>
            <label for="content">Announcement Details</label><br>
            <textarea id="content" name="content" rows="5" cols="50" required placeholder="Provide affected streets, water levels, or schedule..."></textarea>
        </p>
        <p>
            <input type="submit" name="postAnnouncementBtn" value="Publish">
        </p>
    </form>
</body>
</html>