<?php
session_start();
require_once "db.php"; // Include DB connection

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Prevent SQL injection
    $query = "DELETE FROM users WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        // Redirect back with success message
        header("Location: manage_users.php?msg=User+deleted+successfully");
        exit();
    } else {
        echo "Error deleting user: " . mysqli_error($conn);
    }
} else {
    header("Location: manage_users.php");
    exit();
}
?>
