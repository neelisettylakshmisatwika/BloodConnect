<?php
include("db.php");

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "SELECT * FROM notifications WHERE user_id='$user_id' ORDER BY created_at DESC");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<p>{$row['message']} - <small>{$row['created_at']}</small></p>";
}
?>
