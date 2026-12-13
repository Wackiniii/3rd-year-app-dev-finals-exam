<?php
require_once 'core/dbConfig.php';
require_once 'core/validation.php';
require_once 'core/models.php';

requireRole('resident');

$resident = getResidentProfile($pdo, $_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGOS Ticket Submission</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <a href="resident_dashboard.php">Return to Dashboard</a>

    <?php if (isset($_SESSION['message'])) { ?>
        <h1 class="wrap-background"><?php echo htmlspecialchars($_SESSION['message'], ENT_QUOTES, 'UTF-8'); ?></h1>
    <?php } unset($_SESSION['message']); ?>

    <!-- ------------------------------------------------ -->
    <!--               SUBMIT DRAINAGE TICKET             -->
    <!-- ------------------------------------------------ -->
    
    <form class="center-form" action="core/handleForms.php" method="POST" enctype="multipart/form-data">
    <h2>Submit a Drainage Concern</h2>
        <p>
            <label for="issue_category">Issue Category</label><br>
            <select name="issue_category" id="issue_category" required>
                <option value="">Select a category</option>
                <option value="drainage_clog">Drainage Clog</option>
                <option value="road_flooding">Road Flooding</option>
                <option value="water_overflow">Water Overflow</option>
                <option value="damaged_drain">Damaged Drain</option>
                <option value="other">Other</option>
            </select>
        </p>
        <p>
            <label for="description">Description</label><br>
            <textarea name="description" id="description" rows="4" maxlength="255" required></textarea>
        </p>
        <p>
            <label for="address">Concern Address</label><br>
            <input type="text" name="address" id="address"
                   value="<?php echo htmlspecialchars($resident['address'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                   maxlength="255" required>
        </p>
        <p>
            <label for="severity_level">Severity Level</label><br>
            <select name="severity_level" id="severity_level" required>
                <option value="low">Low</option>
                <option value="medium">Medium</option>
                <option value="high">High</option>
                <option value="critical">Critical</option>
            </select>
        </p>
        <p>
            <label for="before_attachment">Before Photo (optional)</label><br>
            <input type="file" name="before_attachment" id="before_attachment"
                   accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
        </p>
        <p>
            <input type="submit" name="submitTicket" value="Submit Ticket">
        </p>
    </form>

</body>
</html>