<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'individual'){
    header("Location: login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $user_id = $_SESSION['user_id'];
    $blood_type = $_POST['blood_type'];
    $units = $_POST['units'];
    $location = $_POST['location'];

    $sql = "INSERT INTO donations (user_id, blood_type, units, location, status)
            VALUES ('$user_id', '$blood_type', '$units', '$location', 'pending')";
    if(mysqli_query($conn, $sql)){
        echo "Donation request submitted!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<form method="POST">
    <label>Blood Type:</label>
    <input type="text" name="blood_type" required><br>
    <label>Units:</label>
    <input type="number" name="units" required><br>
    <label>Location:</label>
    <input type="text" name="location" required><br>
    <button type="submit">Request Donation</button>
</form>
