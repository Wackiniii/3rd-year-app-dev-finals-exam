<?php
// --------------------------------------------
// DATABASE CONFIGURATION
// Establishes the PDO connection to the database (agos_system)
// --------------------------------------------

$host = "localhost";
$user = "root";
$password = "";
$dbname = "agos_system";
$dsn = "mysql:host={$host};dbname={$dbname}";
$pdo = new PDO($dsn, $user, $password);
$pdo->exec("SET time_zone = '+08:00';");

if ($pdo) {
    echo "Successfully connected to the database, " . $dbname;
}
else {
    echo "Connection failed";
}

?>