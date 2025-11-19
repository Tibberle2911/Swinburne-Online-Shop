<?php
$host = "feenix-mariadb.swin.edu.au";
$user = "s104763860";
$pswd = "291102";
$dbname = "s104763860_db";

// Turn on error reporting
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $pswd, $dbname);

    // Set the character set to utf8mb4
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    error_log("Database connection error: " . $e->getMessage());
    die("Connection failed: " . $e->getMessage());
}
?>
