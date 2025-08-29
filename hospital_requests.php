<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'hospital'){
    header("Location: login.php");
    exit();
}

$hospital_id = $_SESSION['user_id'];

if(isset($_GET['accept'])){
    $request_id = $_GET['accept'];
    mysqli_query($conn, "UPDATE donations SET status='accepted', hospital_id='$hospital_id' WHERE id='$request_id'");
    include 'points_update.php'; // donor ki points ivvadam
}
if(isset($_GET['reject'])){
    $request_id = $_GET['reject'];
    mysqli_query($conn, "UPDATE donations SET status='rejected', hospital_id='$hospital_id' WHERE id='$request_id'");
}

$result = mysqli_query($conn, "SELECT * FROM donations WHERE status='pending'");
while($row = mysqli_fetch_assoc($result)){
    echo "Donor ID: ".$row['user_id']." | Blood Type: ".$row['blood_type']." | Units: ".$row['units']." | 
    <a href='?accept=".$row['id']."'>Accept</a> | <a href='?reject=".$row['id']."'>Reject</a><br>";
}
?>
