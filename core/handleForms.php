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

    // Handles Validations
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

?>