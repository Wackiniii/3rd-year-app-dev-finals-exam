<?php 
// --------------------------------------------
// HANDLE FORMS
// Basically the middle man between models.php
// and HTML files that handles the buttons which 
// will call SQL queries.
// --------------------------------------------
require_once 'dbConfig.php';
require_once 'validation.php';
require_once 'models.php';

// ---------------------------------------------------------------------------
// Resident Registration
if (isset($_POST['registerBtn'])) {
    $full_name = sanitizeInput($_POST['full_name']);
    $contact_number = sanitizeInput($_POST['contact_number']);
    $address = sanitizeInput($_POST['address']);
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    $_SESSION['old'] = [
        'full_name'   => $full_name,
        'contact_number' => $contact_number,
        'address'  => $address,
        'email' => $email
    ];

    if (empty($full_name) || empty($contact_number) || empty($address)
        || empty($email) || empty($password) || empty($confirm_password)) {
            $_SESSION['message'] = "Please make sure the input fields 
            are not empty for registration!";
            header("Location: ../registration.php");
            exit();
    }
    if (!validateEmail($email)) {
        $_SESSION['message'] = "Please enter a valid email address!";
        header("Location: ../registration.php");
        exit();
    }
    if (!validateContactNumber($contact_number)) {
        $_SESSION['message'] = "Contact number must be 11 digits starting with 09!";
        header("Location: ../registration.php");
        exit();
    }
    if (!validatePassword($password)) {
        $_SESSION['message'] = "Password must be at least 8 characters with both letters (uppercase and lowercase) and numbers!";
        header("Location: ../registration.php");
        exit();
    }
    if ($password !== $confirm_password) {
        $_SESSION['message'] = "Please check if both passwords are equal!";
        header("Location: ../registration.php");
        exit();
    }

    // Sents user inputs to the database
    if (registerUser($pdo, $email, $password, $full_name, $contact_number, $address)) {
			unset($_SESSION['old']);
            $_SESSION['message'] = "You have been registered. Please wait for the verification before logging in!";
			header("Location: ../login.php");
			exit();
		} else {
			header("Location: ../registration.php");
			exit;
		}
	}

// Universal Login (Residents, Barangay Officials, Admin)
if (isset($_POST['loginBtn'])) {
    $email    = sanitizeInput($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $_SESSION['message'] = "Please make sure the input fields 
		are not empty for the login!";
        header("Location: ../login.php");
        exit();
    }

    $query = loginUser($pdo, $email, $password);
    if ($query) {
        header("Location: ../index.php");
		exit();
    } else {
		$_SESSION['message'] = "Invalid credentials";
		header("Location: ../login.php");
		exit();
	}
}

// Logout 
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: ../login.php");
    exit;
}

// ---------------------------------------------------------------------------
// Create Barangay Official Account
if (isset($_POST['insertOfficialBtn'])) {
    requireRole('admin');

    $full_name      = sanitizeInput($_POST['official_name']);
    $email          = sanitizeInput($_POST['official_email']);
    $contact_number = sanitizeInput($_POST['official_contact']);
    $password       = $_POST['official_password'];

    if (empty($full_name) || empty($email) || empty($contact_number) || empty($password)) {
        $_SESSION['message'] = "Please fill in all required fields.";
        header("Location: ../register_official.php");
        exit();
    }
    if (!validateEmail($email)) {
        $_SESSION['message'] = "Please enter a valid email address.";
        header("Location: ../register_official.php");
        exit();
    }
    if (!validateContactNumber($contact_number)) {
        $_SESSION['message'] = "Contact number must be 11 digits starting with 09.";
        header("Location: ../register_official.php");
        exit();
    }
    if (!validatePassword($password)) {
        $_SESSION['message'] = "Password must be at least 8 characters with both letters and numbers.";
        header("Location: ../register_official.php");
        exit();
    }

    if (createOfficial($pdo, $email, $password, $full_name, $contact_number)) {
        $_SESSION['message'] = "Barangay Official account created successfully!";
        header("Location: ../admin_dashboard.php");
        exit();
    } else {
        header("Location: ../register_official.php");
        exit();
    }
}

// Activate Barangay Official Account
if (isset($_GET['activateOfficial']) && isset($_GET['officials_id'])) {
    requireRole('admin');
    $officials_id = $_GET['officials_id'];

    if ($officials_id === intval($_SESSION['user_id'])) {
        $_SESSION['message'] = "You cannot modify your own active session.";
    } elseif (updateOfficialStatus($pdo, $officials_id, 'active')) {
        $_SESSION['message'] = "Official account activated.";
    } else {
        $_SESSION['message'] = "Failed to activate official account.";
    }
    header("Location: ../admin_dashboard.php");
    exit();
}

// Deactivate Barangay Official Account
if (isset($_GET['deactivateOfficial']) && isset($_GET['officials_id'])) {
    requireRole('admin');
    $officials_id = $_GET['officials_id'];

    if ($officials_id === intval($_SESSION['user_id'])) {
        $_SESSION['message'] = "You cannot deactivate your own account.";
    } elseif (updateOfficialStatus($pdo, $officials_id, 'deactivated')) {
        $_SESSION['message'] = "Official account deactivated.";
    } else {
        $_SESSION['message'] = "Failed to deactivate official account.";
    }
    header("Location: ../admin_dashboard.php");
    exit();
}

// Verify Resident Account
if (isset($_GET['verifyResident']) && isset($_GET['users_id'])) {
    requireRole('admin');
    $users_id = $_GET['users_id'];

    if (updateResidentStatus($pdo, $users_id, 'verified')) {
        $_SESSION['message'] = "Resident account verified successfully.";
    } else {
        $_SESSION['message'] = "Failed to verify resident account.";
    }
    header("Location: ../admin_dashboard.php");
    exit();
}

// Suspend Resident Account
if (isset($_GET['suspendResident']) && isset($_GET['users_id'])) {
    requireRole('admin');
    $users_id = $_GET['users_id'];

    if (updateResidentStatus($pdo, $users_id, 'suspended')) {
        $_SESSION['message'] = "Resident account suspended.";
    } else {
        $_SESSION['message'] = "Failed to suspend resident account.";
    }
    header("Location: ../admin_dashboard.php");
    exit();
}

// ---------------------------------------------------------------------------
// Resident Ticket Submission
if (isset($_POST['submitTicket'])) {
    requireRole('resident');

    $issue_category = sanitizeInput($_POST['issue_category']);
    $description = sanitizeInput($_POST['description']);
    $address = sanitizeInput($_POST['address']);
    $severity_level = sanitizeInput($_POST['severity_level']);
    $allowedCategories = ['drainage_clog', 'road_flooding', 'water_overflow', 'damaged_drain', 'other'];
    $allowedSeverities = ['low', 'medium', 'high', 'critical'];

    if (empty($issue_category) || empty($description) || empty($address)
        || empty($severity_level)) {
        $_SESSION['message'] = "Please complete all required ticket fields!";
        header("Location: ../submit_ticket.php");
        exit();
    }

    if (!in_array($issue_category, $allowedCategories, true)
        || !in_array($severity_level, $allowedSeverities, true)) {
        $_SESSION['message'] = "Invalid ticket category or severity level.";
        header("Location: ../submit_ticket.php");
        exit();
    }

    $attachment_name = null;

    if (isset($_FILES['before_attachment'])
        && $_FILES['before_attachment']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['before_attachment'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['message'] = "The attachment could not be uploaded.";
            header("Location: ../resident_dashboard.php");
            exit();
        }

        if ($file['size'] > 5 * 1024 * 1024) {
            $_SESSION['message'] = "The attachment must not exceed 5 MB.";
            header("Location: ../resident_dashboard.php");
            exit();
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);
        $allowedMimeTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowedMimeTypes[$mimeType])) {
            $_SESSION['message'] = "Only JPG, PNG, and WebP images are allowed.";
            header("Location: ../resident_dashboard.php");
            exit();
        }

        $attachment_name = 'ticket_' . time() . '_' . bin2hex(random_bytes(6))
            . '.' . $allowedMimeTypes[$mimeType];
        $uploadDirectory = __DIR__ . '/../assets/uploads/';
        $uploadPath = $uploadDirectory . $attachment_name;

        if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
            $_SESSION['message'] = "The attachment could not be saved.";
            header("Location: ../resident_dashboard.php");
            exit();
        }
    }

    $ticket_id = createResidentTicket(
        $pdo,
        $_SESSION['user_id'],
        $issue_category,
        $description,
        $address,
        $severity_level,
        $attachment_name
    );

    if ($ticket_id) {
        $_SESSION['message'] = "Your drainage concern ticket has been submitted.";
    } else {
        if ($attachment_name) {
            @unlink(__DIR__ . '/../assets/uploads/' . $attachment_name);
        }
        $_SESSION['message'] = "Your ticket could not be submitted.";
    }

    header("Location: ../resident_dashboard.php");
    exit();
}

// Resident Ticket Cancellation
if (isset($_POST['cancelTicket'])) {
    requireRole('resident');

    $ticket_id = filter_input(INPUT_POST, 'ticket_id', FILTER_VALIDATE_INT);

    if (!$ticket_id || !cancelResidentTicket($pdo, $ticket_id, $_SESSION['user_id'])) {
        $_SESSION['message'] = "The ticket could not be cancelled.";
    } else {
        $_SESSION['message'] = "Your ticket has been cancelled.";
    }

    header("Location: ../resident_dashboard.php");
    exit();
}


?>