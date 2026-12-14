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

requireRole('admin');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGOS Admin Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <a href="core/handleForms.php?logout=true">Logout</a>

	<?php if (isset($_SESSION['message'])) { ?>
		<h1 class="wrap-background"><?php echo $_SESSION['message']; ?></h1>
	<?php } unset($_SESSION['message']); ?>

    <h1>AGOS Administrator Dashboard</h1>
    <p>Welcome, <b><?= htmlspecialchars($_SESSION['full_name'], ENT_QUOTES, 'UTF-8'); ?></b> (Administrator)</p>
    <p><a href="profile.php">+ Update Profile</a></p>
    <br>
    <!-- ------------------------------------------------ -->
    <!--   RESIDENT ACCOUNT MANAGEMENT AND VERIFICATION   -->
    <!-- ------------------------------------------------ -->

    <h2>Registered Resident Accounts</h2>
    <table style="width:100%;">
	    <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Contact Number</th>
            <th>Barangay Address</th>
            <th>Status</th>
            <th>Registered At</th>
            <th>Action</th>
	    </tr>

    <?php $getAllResidents = getAllResidents($pdo); ?>
    <?php foreach ($getAllResidents as $row) { ?>
        <tr>
            <td><?php echo $row['users_id']; ?></td>
            <td><?php echo $row['full_name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['contact_number']; ?></td>
            <td><?php echo $row['address']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td>
                <?php echo htmlspecialchars(date('M j, Y g:i A', 
                strtotime($row['created_at'])),ENT_QUOTES,'UTF-8'); ?>
            </td>
            <td>
                <a href="core/handleForms.php?verifyResident=1&users_id=<?php echo $row['users_id']; ?>">Verify</a> |
                <a href="core/handleForms.php?suspendResident=1&users_id=<?php echo $row['users_id']; ?>">Suspend</a>
            </td>
        </tr>
    <?php } ?>
    </table>

    <!-- ------------------------------------------------ -->
    <!--       BARANGAY OFFICIALS ACCOUNT MANAGEMENT      -->
    <!-- ------------------------------------------------ -->
    <h2>Barangay Officials Management</h2>
    <p><a href="register_official.php">+ Register New Barangay Official</a></p>
    <table style="width:100%;">
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Contact Number</th>
            <th>Role</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>

    <?php $getAllOfficials = getAllOfficials($pdo); ?>
    <?php foreach ($getAllOfficials as $row) { ?>
        <tr>
            <td><?php echo $row['officials_id']; ?></td>
            <td><?php echo $row['full_name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['contact_number']; ?></td>
            <td><?php echo $row['role']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td>
                <?php echo htmlspecialchars(date('M j, Y g:i A', 
                strtotime($row['created_at'])),ENT_QUOTES,'UTF-8'); ?>
            </td>
            <td>
                <?php if ($row['officials_id'] == $_SESSION['user_id']) { ?>
                    <em>(Current Session)</em>
                <?php } else { ?>
                    <a href="core/handleForms.php?activateOfficial=1&officials_id=<?php echo $row['officials_id']; ?>">Activate</a> |
                    <a href="core/handleForms.php?deactivateOfficial=1&officials_id=<?php echo $row['officials_id']; ?>">Deactivate</a>
                <?php } ?>
            </td>
        </tr>
    <?php } ?>
    </table>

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
                <a href="core/handleForms.php?archiveTicket=1&ticket_id=<?php echo $row['ticket_id']; ?>">Archive</a> |
                <a href="core/handleForms.php?deleteTicket=1&ticket_id=<?php echo $row['ticket_id']; ?>"
                    onclick="return confirm('Are you sure you want to permanently delete Ticket #<?php echo $row['ticket_id']; ?>?');">Delete
                </a>
            </td>
        </tr>
    <?php } ?>
    </table>    
</body>
</html>