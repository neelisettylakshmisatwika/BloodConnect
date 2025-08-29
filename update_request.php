<?php
session_start();
include("config.php");

if($_SESSION['user_type'] != 'hospital'){
    die("Access denied.");
}

$request_id = $_GET['id'];
$action = $_GET['action'];

if($action == 'accept'){
    $status = 'accepted';

    // Update status
    mysqli_query($conn, "UPDATE donation_requests SET status='accepted' WHERE id='$request_id'");

    // Award points
    $req = mysqli_fetch_assoc(mysqli_query($conn, 
        "SELECT individual_id, blood_group FROM donation_requests WHERE id='$request_id'"));
    $individual_id = $req['individual_id'];
    $blood_group = $req['blood_group'];

    // Points system (example: rare groups get more points)
    $points = 10;
    if($blood_group == "O-" || $blood_group == "AB-"){ $points = 20; }

    mysqli_query($conn, "UPDATE users SET points = points + $points WHERE id='$individual_id'");

    echo "Request accepted & points awarded!";
}
elseif($action == 'reject'){
    mysqli_query($conn, "UPDATE donation_requests SET status='rejected' WHERE id='$request_id'");
    echo "Request rejected!";
}
?>
