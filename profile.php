<?php
session_start();
include("config.php");

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['id'];
$query = "SELECT * FROM users WHERE id='$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Profile</title>
  <style>
      body {
          font-family: Arial, sans-serif;
          background: #f7f9fc;
          margin: 0;
          padding: 0;
      }
      .container {
          width: 60%;
          margin: 50px auto;
          background: #fff;
          padding: 30px;
          border-radius: 12px;
          box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      }
      h2 {
          text-align: center;
          color: #c62828;
          margin-bottom: 20px;
      }
      .profile-info {
          margin: 15px 0;
          font-size: 18px;
          padding: 12px;
          border-bottom: 1px solid #ddd;
      }
      .profile-info b {
          color: #333;
      }
      .btn {
          display: inline-block;
          margin-top: 20px;
          padding: 12px 20px;
          background: #c62828;
          color: #fff;
          text-decoration: none;
          border-radius: 8px;
          transition: 0.3s;
      }
      .btn:hover {
          background: #b71c1c;
      }
      .center {
          text-align: center;
      }
  </style>
</head>
<body>
<div class="container">
    <h2>👤 User Profile</h2>

    <div class="profile-info"><b>Name:</b> <?php echo $user['fullname']; ?></div>
    <div class="profile-info"><b>Email:</b> <?php echo $user['email']; ?></div>
    <div class="profile-info"><b>User Type:</b> <?php echo ucfirst($user['type']); ?></div>

    <?php if($user['type'] == "individual"){ ?>
        <div class="profile-info"><b>Blood Group:</b> <?php echo $user['blood_type']; ?></div>
        <div class="profile-info"><b>Points Earned:</b> ⭐ <?php echo $user['points']; ?> Points</div>
    <?php } ?>

    <?php if($user['type'] == "hospital"){ ?>
        <div class="profile-info"><b>Location:</b> 📍 <?php echo $user['location']; ?></div>
        <div class="center">
            <a href="hospital_requests.php" class="btn">📋 View Donation Requests</a>
        </div>
    <?php } ?>

    <div class="center">
        <a href="dashboard.php" class="btn">⬅ Back to Dashboard</a>
    </div>
</div>
</body>
</html>
