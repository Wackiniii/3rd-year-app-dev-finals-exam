<?php  
function requireLogin() {
    if (!isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
        header("Location: login.php");
        exit;
    }
}

function requireRole($allowedRoles) {
    requireLogin();

    if (!is_array($allowedRoles)) {
        $allowedRoles = [$allowedRoles];
    }

    if (!in_array($_SESSION['role'], $allowedRoles, true)) {
        header("Location: index.php");
        exit();
    }
}

function redirectIfAuthenticated() {
    if (!isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
        header("Location: index.php");
        exit();
    }
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validateContactNumber($contact) {
    return preg_match('/^09[0-9]{9}$/', $contact) === 1;
}

function validatePassword($password) {
	if (strlen($password) >= 8) {
		$hasLower = false;
		$hasUpper = false;
		$hasNumber = false;

	    for ($i = 0; $i < strlen($password); $i++) {

	    	if (ctype_lower($password[$i])) {
	    		$hasLower = true; 
	        } 
	        else if (ctype_upper($password[$i])) {
	            $hasUpper = true; 
	        } 
	        else if (ctype_digit($password[$i])) {
	            $hasNumber = true;
	        }

	        if ($hasLower && $hasUpper && $hasNumber) {
	            return true; 
	        }
	    }
	}
	else {
		return false; 
	}
}

function sanitizeInput($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}

?>