<?php
session_start();
include("config.php");

// Ensure only hospital can access
if($_SESSION['user_type'] != 'hospital'){
    die("Access denied.");
}

$hospital_id = $_SESSION['user_id'];

// Fetch pending requests
$sql = "SELECT dr.id, u.full_name, dr.blood_group, dr.status 
        FROM donation_requests dr 
        JOIN users u ON dr.individual_id = u.id
        WHERE dr.hospital_id = '$hospital_id' AND dr.status='pending'";
$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)){
    echo "<p>".$row['full_name']." requested to donate (".$row['blood_group'].") 
    - Status: ".$row['status'].
    " <a href='update_request.php?id=".$row['id']."&action=accept'>Accept</a> | 
      <a href='update_request.php?id=".$row['id']."&action=reject'>Reject</a></p>";
}
?>
