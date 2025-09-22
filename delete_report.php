<?php
session_start();
include('db.php');

if (!isset($_SESSION['engineerid'])) {
    header("Location: login.php");
    exit();
}

$engineerid = $_SESSION['engineerid'];

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "Invalid request!";
    exit();
}

$id = $_GET['id'];

// Verify report belongs to logged-in engineer
$sql = "SELECT * FROM report WHERE id = '$id' AND engineerid = '$engineerid'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "You are not authorized to delete this report!";
    exit();
}

// Delete report
$delete_sql = "DELETE FROM report WHERE id = '$id' AND engineerid = '$engineerid'";

if (mysqli_query($conn, $delete_sql)) {
    header("Location: engineer_manage_report.php");
    exit();
} else {
    echo "Error deleting report: " . mysqli_error($conn);
}
?>
