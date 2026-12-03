<?php
// BloodBridge - Database connection (MySQLi)
ob_start(); // buffer output so header("Location:...") redirects work on every page
session_start();

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bloodbridge_db');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

function is_logged_in() {
    return isset($_SESSION['donor_id']);
}
function is_admin() {
    return isset($_SESSION['admin_id']);
}
function esc($str) {
    global $conn;
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}
// Days since a donor's last donation (null if never donated)
function days_since_last_donation($date) {
    if (!$date) return null;
    return (int) ((time() - strtotime($date)) / 86400);
}
// A donor can donate again after 90 days (standard rule)
function is_eligible($last_donation_date) {
    $days = days_since_last_donation($last_donation_date);
    return $days === null || $days >= 90;
}
?>
