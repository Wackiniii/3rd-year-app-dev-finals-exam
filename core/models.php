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

// Registration & Login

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

// Get Users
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
?>