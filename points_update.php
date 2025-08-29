<?php
// This file is called only when hospital accepts request
include 'db.php';

if(isset($request_id)){
    $donation = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM donations WHERE id='$request_id'"));
    $donor_id = $donation['user_id'];
    $blood_type = $donation['blood_type'];

    // Points system (rare blood groups get more points)
    $points = 10;
    if(in_array($blood_type, ['AB-', 'O-'])){
        $points = 20;
    }

    mysqli_query($conn, "UPDATE users SET points = points + $points WHERE id='$donor_id'");
}
?>
