<?php 
// --------------------------------------------
// INDEX PAGE (Redirects user based on their role)
// Redirects authenticated account based on their
// role. 
//
// + Verified Residents should be redirected to
// resident_dashboard.
// + Barangay Officials should be redirected to
// official_dashboard. 
// + Administrator should be redirected to
// admin_dashboard.
// --------------------------------------------
require_once 'core/dbConfig.php';
require_once 'core/validation.php';

requireLogin();

switch ($_SESSION['role']) {
    case 'admin':
        header("Location: admin_dashboard.php");
        exit();
    case 'official':
        header("Location: official_dashboard.php");
        exit();
    case 'resident':
        header("Location: resident_dashboard.php");
        exit();
    default:
        session_unset();
        session_destroy();
        header("Location: login.php");
        exit();
    }
?>