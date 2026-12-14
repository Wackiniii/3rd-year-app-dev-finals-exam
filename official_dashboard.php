<?php
// --------------------------------------------
// BARANGAY OFFICIAL DASHBOARD
// Allows the Barangay Officials to view posted
// advisories and manage tickets from the residents
// --------------------------------------------
require_once 'core/dbConfig.php';
require_once 'core/validation.php';
require_once 'core/models.php';

requireRole('official');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGOS Barangay Official Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <a href="core/handleForms.php?logout=true">Logout</a>

    <?php if (isset($_SESSION['message'])) { ?>
		<h1 class="wrap-background"><?php echo $_SESSION['message']; ?></h1>
	<?php } unset($_SESSION['message']); ?>

    <h1>AGOS Barangay Official Dashboard</h1>
    <p>Welcome, <b><?php echo $_SESSION['full_name']; ?></b> (Barangay Official)</p>
    <p><a href="profile.php">+ Update Profile</a></p>
    <br>

    <!-- ------------------------------------------------ -->
    <!--             RESIDENT TICKET MANAGEMENT           -->
    <!-- ------------------------------------------------ -->
    <h2>Drainage &amp; Flood Reports</h2>
    <table style="width:100%;">
        <tr>
            <th>ID</th>
            <th>Resident</th>
            <th>Category</th>
            <th>Description</th>
            <th>Location / Address</th>
            <th>Severity</th>
            <th>Status</th>
            <th>Merged Into</th>
            <th>Handled By</th>
            <th>Remarks</th>
            <th>Date Reported</th>
            <th>Actions</th>
        </tr>
    <?php $getAllTickets = getAllTickets($pdo); ?>
    <?php foreach ($getAllTickets as $row) { ?>
        <tr>
            <td><?php echo $row['ticket_id']; ?></td>
            <td>
                <?php echo $row['resident_name']; ?><br>
                <small><?php echo $row['resident_contact']; ?></small>
            </td>
            <td><?php echo $row['issue_category']; ?></td>
            <td><?php echo $row['description']; ?></td>
            <td><?php echo $row['address']; ?></td>
            <td><?php echo $row['severity_level']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td><?php echo $row['merged_id'] ? '#' . $row['merged_id'] : '-'; ?></td>
            <td><?php echo $row['official_name'] ? $row['official_name'] : 'Unassigned'; ?></td>
            <td><?php echo $row['remarks'] ? $row['remarks'] : '-'; ?></td>
            <td>
                <?php echo htmlspecialchars(date('M j, Y g:i A', 
                strtotime($row['created_at'])),ENT_QUOTES,'UTF-8'); ?>
            </td>
            <td>
                <a href="update_ticket.php?ticket_id=<?php echo $row['ticket_id']; ?>">Manage</a> |
                <a href="core/handleForms.php?archiveTicket=1&ticket_id=<?php echo $row['ticket_id']; ?>">Archive</a>
            </td>
        </tr>
    <?php } ?>
    </table>

    <!-- ------------------------------------------------ -->
    <!--               BARANGAY ANNOUNCEMENTS             -->
    <!-- ------------------------------------------------ -->
    <h2>Barangay Announcements</h2>
    <p><a href="post_announcement.php">+ Post New Announcement</a></p>
    <table style="width:100%;">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Type</th>
            <th>Content</th>
            <th>Posted By</th>
            <th>Date Posted</th>
            <th>Actions</th>
        </tr>
    <?php $getAllAnnouncements = getAllAnnouncements($pdo); ?>
    <?php foreach ($getAllAnnouncements as $row) { ?>
        <tr>
            <td><?php echo $row['announcement_id']; ?></td>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo $row['type']; ?></td>
            <td><?php echo $row['content']; ?></td>
            <td><?php echo $row['posted_by']; ?></td>
            <td><?php echo $row['created_at']; ?></td>
            <td>
                <a href="core/handleForms.php?deleteAnnouncement=1&announcement_id=<?php echo $row['announcement_id']; ?>">Delete</a>
            </td>
        </tr>
    <?php } ?>
    </table>

</body>
</html>