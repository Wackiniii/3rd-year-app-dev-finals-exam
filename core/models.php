<?php
// --------------------------------------------
// DATABASE MODELS
// Handles different SQL statements that will
// be sent to the handleForms.php
// --------------------------------------------
function isEmailTaken($pdo, $email) {
    $checkUserSql = "SELECT users_id FROM users WHERE email = ?";
    $checkUserStmt = $pdo->prepare($checkUserSql);
    $checkUserStmt->execute([$email]);
	if ($checkUserStmt->fetch()) {
		return true;
	}

    $checkOfficialSql = "SELECT officials_id FROM barangay_officials WHERE email = ?";
    $checkOfficialStmt = $pdo->prepare($checkOfficialSql);
    $checkOfficialStmt->execute([$email]);
	
    if ($checkOfficialStmt->fetch()) {
		return true;
	}
    return false;
}

// ---------------------------------------------------------------------------
// Registration & Login
// Handles registration of the residents and
// officials and the overall login functionality.
function registerUser($pdo, $email, $password, $full_name, $contact_number, $address) {
    if (isEmailTaken($pdo, $email)) {
        $_SESSION['message'] = "Email is already taken.";
        return false;
    }

    $hashedPassword = password_hash($password, PASSWORD_ARGON2ID);
    $sql = "INSERT INTO users (email, password, full_name, contact_number, address, status) 
            VALUES (?, ?, ?, ?, ?, 'pending')";
    $stmt = $pdo->prepare($sql);
    $executeQuery = $stmt->execute([$email, $hashedPassword, $full_name, 
                                $contact_number, $address]);
    
    if ($executeQuery) {
        return true;
    }
}

function loginUser($pdo, $email, $password) {
    // Checks barangay_officials (Barangay Official / Admin)
    $sqlOfficial = "SELECT * FROM barangay_officials WHERE email = ?";
    $stmtOfficial = $pdo->prepare($sqlOfficial);
    $stmtOfficial->execute([$email]);
    
    $official = $stmtOfficial->fetch();
    $isAuthenticatedOfficial = $official && password_verify($password, $official['password']);
    
    if ($isAuthenticatedOfficial && $official['status'] !== 'active') {
        $_SESSION['message'] = "Your official account is deactivated.";
        return false;
    }

    if ($isAuthenticatedOfficial) {
        $_SESSION['user_id']   = $official['officials_id'];
        $_SESSION['full_name'] = $official['full_name'];
        $_SESSION['email']     = $official['email'];
        $_SESSION['role']      = $official['role']; // 'admin' or 'official'
        return true;
    }

    // Checks users (Residents)
    $sqlUser = "SELECT * FROM users WHERE email = ?";
    $stmtUser = $pdo->prepare($sqlUser);
    $stmtUser->execute([$email]);
    
    $user = $stmtUser->fetch();
    $isAuthenticatedUser = $user && password_verify($password, $user['password']);

    if ($isAuthenticatedUser && $user['status'] === 'pending') {
        $_SESSION['message'] = "Your account is still pending barangay verification.";
        return false;
    }

    if ($isAuthenticatedUser && $user['status'] === 'suspended') {
        $_SESSION['message'] = "Your account has been suspended. Please contact the barangay.";
        return false;
    }

    if ($isAuthenticatedUser) {
        $_SESSION['user_id']   = $user['users_id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email']     = $user['email'];
        $_SESSION['role']      = 'resident';
        return true;
    }
}

// Fetch all registered residents for the Admin dashboard
function getAllResidents($pdo) {
    $sql = "SELECT users_id, full_name, email, contact_number, address, status, created_at 
            FROM users 
            ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

// Fetch all barangay officials and administrators for the Admin dashboard
function getAllOfficials($pdo) {
    $sql = "SELECT officials_id, full_name, email, contact_number, role, status, created_at 
            FROM barangay_officials 
            ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

// ---------------------------------------------------------------------------
// Profile Management

// Fetches resident or barangay official profile
function getAccountProfile($pdo, $id, $role) {
    if ($role === 'resident') {
        $sql = "SELECT 
                users_id AS id, email, full_name, contact_number, address 
                FROM users 
                WHERE users_id = ?";
    } else {
        $sql = "SELECT officials_id AS id, email, full_name, contact_number, role 
                FROM barangay_officials 
                WHERE officials_id = ?";
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Checks the email if already taken
function isEmailTakenByOther($pdo, $email, $id, $role) {
    if ($role === 'resident') {
        $stmt1 = $pdo->prepare("SELECT users_id FROM users WHERE email = ? AND users_id != ?");
        $stmt1->execute([$email, $id]);
        $stmt2 = $pdo->prepare("SELECT officials_id FROM barangay_officials WHERE email = ?");
        $stmt2->execute([$email]);
    } else {
        $stmt1 = $pdo->prepare("SELECT users_id FROM users WHERE email = ?");
        $stmt1->execute([$email]);
        $stmt2 = $pdo->prepare("SELECT officials_id FROM barangay_officials WHERE email = ? AND officials_id != ?");
        $stmt2->execute([$email, $id]);
    }
    return ($stmt1->fetch() || $stmt2->fetch());
}

// Updates account profile
function updateAccountProfile($pdo, $id, $role, $email, $contact_number, $new_password = null) {
    if (isEmailTakenByOther($pdo, $email, $id, $role)) {
        $_SESSION['message'] = "Email is already taken.";
        return false;
    }

    $table = ($role === 'resident') ? 'users' : 'barangay_officials';
    $idCol = ($role === 'resident') ? 'users_id' : 'officials_id';

    if (!empty($new_password)) {
        $hashed = password_hash($new_password, PASSWORD_ARGON2ID);
        $sql = "UPDATE {$table} SET email = ?, contact_number = ?, password = ? WHERE {$idCol} = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$email, $contact_number, $hashed, $id]);
    } else {
        $sql = "UPDATE {$table} SET email = ?, contact_number = ? WHERE {$idCol} = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$email, $contact_number, $id]);
    }
}

// ---------------------------------------------------------------------------
// Creates Barangay Official Account
function createOfficial($pdo, $email, $password, $full_name, $contact_number) {
    if (isEmailTaken($pdo, $email)) {
        $_SESSION['message'] = "Email is already taken.";
        return false;
    }

    $hashedPassword = password_hash($password, PASSWORD_ARGON2ID);
    $sql = "INSERT INTO barangay_officials (email, password, full_name, contact_number, role, status) 
            VALUES (?, ?, ?, ?, 'official', 'active')";

    $stmt = $pdo->prepare($sql);
    $executeQuery = $stmt->execute([$email, $hashedPassword, $full_name, $contact_number]);

    if ($executeQuery) {
        return true;
    }
}
// Update Status
function updateResidentStatus($pdo, $users_id, $status) {
    $sql = "UPDATE users SET status = ? WHERE users_id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$status, $users_id]);
}

function updateOfficialStatus($pdo, $officials_id, $status) {
    $sql = "UPDATE barangay_officials SET status = ? WHERE officials_id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$status, $officials_id]);
}


// ---------------------------------------------------------------------------
// Resident Ticket Models
function getResidentProfile($pdo, $users_id) {
    $sql = "SELECT users_id, full_name, email, contact_number, address, status
            FROM users
            WHERE users_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$users_id]);
    return $stmt->fetch();
}

function createResidentTicket($pdo, $users_id, $issue_category, $description, $address, $severity_level, $attachment_name = null) {
    $sql = "INSERT INTO ticket
            (users_id, issue_category, description, address, severity_level, status)
            VALUES (?, ?, ?, ?, ?, 'pending')";
    $stmt = $pdo->prepare($sql);

    try {
        $pdo->beginTransaction();
        $created = $stmt->execute([
            $users_id,
            $issue_category,
            $description,
            $address,
            $severity_level
        ]);

        if (!$created) {
            $pdo->rollBack();
            return false;
        }

        $ticket_id = $pdo->lastInsertId();

        if (!empty($attachment_name)) {
            $attachmentSql = "INSERT INTO ticket_attachment
                              (ticket_id, attachment_name, type)
                              VALUES (?, ?, 'before')";
            $attachmentStmt = $pdo->prepare($attachmentSql);
            $attachmentCreated = $attachmentStmt->execute([$ticket_id, $attachment_name]);

            if (!$attachmentCreated) {
                $pdo->rollBack();
                return false;
            }
        }

        $pdo->commit();
        return $ticket_id;
    } catch (PDOException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return false;
    }
}

function getResidentTickets($pdo, $users_id) {
    $sql = "SELECT ticket_id, issue_category, description, address,
                   severity_level, status, remarks, created_at
            FROM ticket
            WHERE users_id = ? AND is_archived = 0
            ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$users_id]);
    return $stmt->fetchAll();
}

function cancelResidentTicket($pdo, $ticket_id, $users_id) {
    $sql = "UPDATE ticket
            SET status = 'cancelled'
            WHERE ticket_id = ? AND users_id = ? AND status = 'pending'";
    $stmt = $pdo->prepare($sql);
    $executed = $stmt->execute([$ticket_id, $users_id]);
    return $executed && $stmt->rowCount() === 1;
}

// Announcement Models
// Retrieves barangay announcements for the resident
// dashboard in newest-first order
function getResidentAnnouncements($pdo) {
    $sql = "SELECT a.announcement_id, a.title, a.type, a.content, a.created_at,
                   o.full_name AS official_name
            FROM announcement AS a
            INNER JOIN barangay_officials AS o
                ON a.officials_id = o.officials_id
            ORDER BY a.created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

// ---------------------------------------------------------------------------
// Ticket Management
// Fetch all non-archived tickets with resident and assigned barangay official name
function getAllTickets($pdo) {
    $sql = "SELECT ticket.*, 
                   users.full_name AS resident_name, 
                   users.contact_number AS resident_contact,
                   barangay_officials.full_name AS official_name
            FROM ticket
            JOIN users ON ticket.users_id = users.users_id
            LEFT JOIN barangay_officials ON ticket.officials_id = barangay_officials.officials_id
            WHERE ticket.is_archived = 0
            ORDER BY ticket.created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

// Fetch a ticket by ID
function getTicketById($pdo, $ticket_id) {
    $sql = "SELECT ticket.*, 
                   users.full_name AS resident_name, 
                   users.contact_number AS resident_contact
            FROM ticket
            JOIN users ON ticket.users_id = users.users_id
            WHERE ticket.ticket_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$ticket_id]);
    return $stmt->fetch();
}

// Fetch all 'before' and 'after' photo attachments for a specific ticket
function getTicketAttachments($pdo, $ticket_id) {
    $sql = "SELECT * FROM ticket_attachment WHERE ticket_id = ? ORDER BY created_at ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$ticket_id]);
    return $stmt->fetchAll();
}

// Update ticket status, severity level, remarks, optional merged_id, and assign official
function updateTicketByOfficial($pdo, $ticket_id, $officials_id, $severity_level, $status, $remarks, $merged_id = null) {
    $sql = "UPDATE ticket 
            SET officials_id = ?, 
                severity_level = ?, 
                status = ?, 
                remarks = ?, 
                merged_id = ? 
            WHERE ticket_id = ?";
    $stmt = $pdo->prepare($sql);
    
    $executeQuery = $stmt->execute([$officials_id, $severity_level, $status, $remarks, $merged_id, $ticket_id]); 
    
    if ($executeQuery) {
        return true;
    }
}

//  Deletes Ticket (Only Admin)
function deleteTicket($pdo, $ticket_id) {
    $sql = "DELETE FROM ticket WHERE ticket_id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$ticket_id]);
}

// Save attachment filename into ticket_attachment
function addTicketAttachment($pdo, $ticket_id, $attachment_name, $type = 'after') {
    $sql = "INSERT INTO ticket_attachment (ticket_id, attachment_name, type) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);

    $executeQuery = $stmt->execute([$ticket_id, $attachment_name, $type]);

    if ($executeQuery) {
        return true;
    }
}

// Archive a ticket (sets is_archived = 1)
function archiveTicket($pdo, $ticket_id) {
    $sql = "UPDATE ticket SET is_archived = 1 WHERE ticket_id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$ticket_id]);
}


// Announcement Management
// Fetch all announcements ordered by newest first
function getAllAnnouncements($pdo) {
    $sql = "SELECT announcement.*, barangay_officials.full_name AS posted_by 
            FROM announcement
            JOIN barangay_officials ON announcement.officials_id = barangay_officials.officials_id
            ORDER BY announcement.created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

// Create a new barangay announcement / flood advisory
function createAnnouncement($pdo, $officials_id, $title, $type, $content) {
    $sql = "INSERT INTO announcement (officials_id, title, type, content) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);

    $executeQuery = $stmt->execute([$officials_id, $title, $type, $content]);
    if ($executeQuery) {
        return true;
    }
}

// Delete an announcement by ID
function deleteAnnouncement($pdo, $announcement_id) {
    $sql = "DELETE FROM announcement WHERE announcement_id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$announcement_id]);
}
?>