<?php
include("db.php");

// Hospitals count
$hospitals = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE type='hospital'"));

// Donors count
$donors = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE type='individual'"));

// Requests count
$requests = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM donations"));

echo "<h2>Admin Dashboard</h2>";
echo "<p>Total Hospitals: $hospitals</p>";
echo "<p>Total Donors: $donors</p>";
echo "<p>Total Requests: $requests</p>";
?>
