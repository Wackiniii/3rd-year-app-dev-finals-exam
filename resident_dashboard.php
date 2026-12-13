<?php
// --------------------------------------------------
// RESIDENT DASHBOARD
// Shows verified residents their profile, ticket
// submission form, ticket history, and announcements.
// --------------------------------------------------

require_once 'core/dbConfig.php';
require_once 'core/validation.php';
require_once 'core/models.php';

requireRole('resident');

$resident = getResidentProfile($pdo, $_SESSION['user_id']);
$residentTickets = getResidentTickets($pdo, $_SESSION['user_id']);
$announcements = getResidentAnnouncements($pdo);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGOS Resident Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- ------------------------------------------------ -->
    <!--              SESSION MESSAGE AND LOGOUT           -->
    <!-- ------------------------------------------------ -->
    <a href="core/handleForms.php?logout=true">Logout</a>

    <?php if (isset($_SESSION['message'])) { ?>
        <h1 class="wrap-background"><?php echo htmlspecialchars($_SESSION['message'], ENT_QUOTES, 'UTF-8'); ?></h1>
    <?php } unset($_SESSION['message']); ?>

    <!-- ------------------------------------------------ -->
    <!--                 RESIDENT PROFILE                 -->
    <!-- ------------------------------------------------ -->
    <h1>AGOS Resident Dashboard</h1>
    <p>
        Welcome,
        <b><?php echo htmlspecialchars($_SESSION['full_name'], ENT_QUOTES, 'UTF-8'); ?></b>
        (Resident)
    </p>

    <?php if ($resident) { ?>
        <p>
            Address: <?php echo htmlspecialchars($resident['address'], ENT_QUOTES, 'UTF-8'); ?><br>
            Contact: <?php echo htmlspecialchars($resident['contact_number'], ENT_QUOTES, 'UTF-8'); ?><br>
            Status: <?php echo htmlspecialchars($resident['status'], ENT_QUOTES, 'UTF-8'); ?>
        </p>
    <?php } ?>

    <!-- ------------------------------------------------ -->
    <!--               SUBMIT DRAINAGE TICKET             -->
    <!-- ------------------------------------------------ -->
    <h2>Submit a Drainage Concern</h2>
    <form class="center-form" action="core/handleForms.php" method="POST" enctype="multipart/form-data">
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

    <!-- ------------------------------------------------ -->
    <!--                  RESIDENT TICKETS                -->
    <!-- ------------------------------------------------ -->
    <h2>My Ticket History</h2>
    <table style="width:100%;">
        <tr>
            <th>Ticket ID</th>
            <th>Category</th>
            <th>Description</th>
            <th>Address</th>
            <th>Severity</th>
            <th>Status</th>
            <th>Remarks</th>
            <th>Submitted At</th>
            <th>Action</th>
        </tr>

        <?php foreach ($residentTickets as $row) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['ticket_id']); ?></td>
                <td><?php echo htmlspecialchars(str_replace('_', ' ', ucfirst($row['issue_category']))); ?></td>
                <td><?php echo htmlspecialchars($row['description'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($row['address'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars(ucfirst($row['severity_level'])); ?></td>
                <td><?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $row['status']))); ?></td>
                <td><?php echo htmlspecialchars($row['remarks'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                <td>
                    <?php if ($row['status'] === 'pending') { ?>
                        <form action="core/handleForms.php" method="POST">
                            <input type="hidden" name="ticket_id" value="<?php echo htmlspecialchars($row['ticket_id']); ?>">
                            <input type="submit" name="cancelTicket" value="Cancel">
                        </form>
                    <?php } else { ?>
                        <em>-</em>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>

        <?php if (count($residentTickets) === 0) { ?>
            <tr>
                <td colspan="9">No tickets submitted yet.</td>
            </tr>
        <?php } ?>
    </table>

    <!-- ------------------------------------------------ -->
    <!--                  BARANGAY ANNOUNCEMENTS          -->
    <!-- ------------------------------------------------ -->
    <h2>Barangay Announcements</h2>
    <?php if (count($announcements) === 0) { ?>
        <p>No announcements available.</p>
    <?php } ?>

    <?php foreach ($announcements as $announcement) { ?>
        <article>
            <h3><?php echo htmlspecialchars($announcement['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
            <p>
                <b>Type:</b> <?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $announcement['type']))); ?><br>
                <b>Posted by:</b> <?php echo htmlspecialchars($announcement['official_name'], ENT_QUOTES, 'UTF-8'); ?><br>
                <b>Date:</b> <?php echo htmlspecialchars($announcement['created_at']); ?>
            </p>
            <p><?php echo nl2br(htmlspecialchars($announcement['content'], ENT_QUOTES, 'UTF-8')); ?></p>
        </article>
    <?php } ?>
</body>
</html>