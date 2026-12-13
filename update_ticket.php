<?php
// AGOS: Manage & Resolve Drainage Ticket
// --------------------------------------------
// UPDATE TICKET
// Allows Barangay Officials to Update the
// ticket status.
// --------------------------------------------
require_once 'core/dbConfig.php';
require_once 'core/validation.php';
require_once 'core/models.php';

requireRole('official');

if (!isset($_GET['ticket_id'])) {
    header("Location: official_dashboard.php");
    exit();
}

$ticket_id   = $_GET['ticket_id'];
$ticket      = getTicketById($pdo, $ticket_id);
$attachments = getTicketAttachments($pdo, $ticket_id);

if (!$ticket) {
    $_SESSION['message'] = "Ticket not found.";
    header("Location: official_dashboard.php");
    exit();
}

if ($ticket['status'] === 'cancelled') {
    $_SESSION['message'] = "This ticket has been cancelled and can no longer be updated.";
    header("Location: official_dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGOS Ticket Management</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <a href="official_dashboard.php">Return to Dashboard</a>

    <?php if (isset($_SESSION['message'])) { ?>
		<h1 class="wrap-background"><?php echo $_SESSION['message']; ?></h1>
	<?php } unset($_SESSION['message']); ?>
    
    <!-- ------------------------------------------------ -->
    <!--                VIEW TICKET DETAILS               -->
    <!-- ------------------------------------------------ -->
    <h1>Ticket Management</h1>
    <h2>Report Details</h2>
    <p><b>Resident:</b> <?php echo htmlspecialchars($ticket['resident_name'], ENT_QUOTES, 'UTF-8'); ?> (<?php echo htmlspecialchars($ticket['resident_contact'], ENT_QUOTES, 'UTF-8') ?>)</p>
    <p><b>Category:</b> <?php echo $ticket['issue_category']; ?></p>
    <p><b>Address:</b> <?php echo htmlspecialchars($ticket['address'], ENT_QUOTES, 'UTF-8'); ?></p>
    <p><b>Description:</b> <?php echo htmlspecialchars($ticket['description'], ENT_QUOTES, 'UTF-8'); ?></p>
    <p><b>Date Submitted:</b> <?php echo $ticket['created_at']; ?></p>
    
    <h3>Uploaded Photos (Before &amp; After)</h3>
        <?php if (empty($attachments)) { ?>
            <p>No photos uploaded for this ticket yet.</p>
        <?php } else { ?>
            <?php foreach ($attachments as $att) { ?>
                <div style="display:inline-block; margin-right:15px;">
                    <p><b><?php echo strtoupper($att['type']); ?></b> (<?php echo $att['created_at']; ?>)</p>
                    <img src="assets/uploads/<?php echo $att['attachment_name']; ?>" alt="Ticket Photo" width="220">
                </div>
            <?php } ?>
        <?php } ?>
    
    <!-- ------------------------------------------------ -->
    <!--               UPDATE TICKET STATUS               -->
    <!-- ------------------------------------------------ -->
     <hr>
     <form class="center-form" action="core/handleForms.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="ticket_id" value="<?php echo $ticket['ticket_id']; ?>">
        <h2>Update Status &amp; Resolution</h2>
        <p>
            <label for="severity_level">Severity Level</label><br>
                <select id="severity_level" name="severity_level" required>
                    <option value="low" <?php if ($ticket['severity_level'] === 'low') echo 'selected'; ?>>Low</option>
                    <option value="medium" <?php if ($ticket['severity_level'] === 'medium') echo 'selected'; ?>>Medium</option>
                    <option value="high" <?php if ($ticket['severity_level'] === 'high') echo 'selected'; ?>>High</option>
                    <option value="critical" <?php if ($ticket['severity_level'] === 'critical') echo 'selected'; ?>>Critical</option>
                </select>
        </p>
        <p>
            <label for="status">Ticket Status</label><br>
                <select id="status" name="status" required>
                    <option value="pending" <?php if ($ticket['status'] === 'pending') echo 'selected'; ?>>Pending</option>
                    <option value="verified" <?php if ($ticket['status'] === 'verified') echo 'selected'; ?>>Verified</option>
                    <option value="in_progress" <?php if ($ticket['status'] === 'in_progress') echo 'selected'; ?>>In Progress</option>
                    <option value="resolved" <?php if ($ticket['status'] === 'resolved') echo 'selected'; ?>>Resolved</option>
                    <option value="rejected" <?php if ($ticket['status'] === 'rejected') echo 'selected'; ?>>Rejected</option>
                    <option value="merged" <?php if ($ticket['status'] === 'merged') echo 'selected'; ?>>Merged (Duplicate)</option>
            </select>
        </p>
        <p>
            <label for="merged_id">Parent Ticket ID (Only if Status is Merged)</label><br>
            <input type="number" id="merged_id" name="merged_id" value="<?php echo $ticket['merged_id']; ?>" placeholder="e.g. 12">
        </p>
        <p>
            <label for="remarks">Official Remarks / Action Taken</label><br>
            <textarea id="remarks" name="remarks" rows="4" cols="50" placeholder="Describe inspection findings or cleanup completed...">
                <?php echo htmlspecialchars($ticket['remarks'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
            </textarea>
        </p>
        <p>
            <label for="after_photo">Upload Cleanup / After Photo (Optional)</label><br>
            <input type="file" id="after_photo" name="after_photo" accept=".jpg,.jpeg,.png,.webp">
        </p>
        <p>
            <input type="submit" name="updateTicketBtn" value="Save">
        </p>
     </form>
</body>
</html>