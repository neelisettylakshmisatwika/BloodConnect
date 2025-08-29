<?php
session_start();
include 'db.php';

// Check if hospital is logged in
if (!isset($_SESSION['hospital_id'])) {
    header("Location: login.php");
    exit();
}

$hospital_id = $_SESSION['hospital_id'];

// Handle accept/reject action
if (isset($_GET['action']) && isset($_GET['request_id'])) {
    $action = $_GET['action'];
    $request_id = $_GET['request_id'];

    if ($action == 'accept') {
        // Accept request
        $update = $conn->prepare("UPDATE donation_requests SET status='accepted' WHERE id=? AND hospital_id=?");
        $update->bind_param("ii", $request_id, $hospital_id);
        $update->execute();

        // Fetch donor
        $getUser = $conn->prepare("SELECT individual_id, blood_group FROM donation_requests WHERE id=?");
        $getUser->bind_param("i", $request_id);
        $getUser->execute();
        $result = $getUser->get_result()->fetch_assoc();

        $individual_id = $result['individual_id'];
        $blood_group = $result['blood_group'];

        // Points system
        $points = 10;
        if (in_array($blood_group, ['AB-', 'O-'])) {
            $points = 20;
        }

        $updatePoints = $conn->prepare("UPDATE users SET points = points + ? WHERE id=?");
        $updatePoints->bind_param("ii", $points, $individual_id);
        $updatePoints->execute();

        echo "<p style='color:green;'>Request accepted & donor awarded points!</p>";

    } elseif ($action == 'reject') {
        // Reject request
        $update = $conn->prepare("UPDATE donation_requests SET status='rejected' WHERE id=? AND hospital_id=?");
        $update->bind_param("ii", $request_id, $hospital_id);
        $update->execute();

        echo "<p style='color:red;'>Request rejected!</p>";
    }
}

// Fetch all requests for this hospital
$sql = $conn->prepare("SELECT dr.id, u.full_name, u.blood_group, dr.status, dr.created_at 
                       FROM donation_requests dr
                       JOIN users u ON dr.individual_id = u.id
                       WHERE dr.hospital_id=? ORDER BY dr.created_at DESC");
$sql->bind_param("i", $hospital_id);
$sql->execute();
$result = $sql->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Donation Requests</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        th { background-color: #f44336; color: white; }
        a { text-decoration: none; padding: 6px 12px; border-radius: 5px; }
        .accept { background: green; color: white; }
        .reject { background: red; color: white; }
    </style>
</head>
<body>
    <h2>Donation Requests for Your Hospital</h2>
    <table>
        <tr>
            <th>Donor Name</th>
            <th>Blood Group</th>
            <th>Status</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
        <?php while($row = $result->fetch_assoc()){ ?>
        <tr>
            <td><?= $row['full_name'] ?></td>
            <td><?= $row['blood_group'] ?></td>
            <td><?= ucfirst($row['status']) ?></td>
            <td><?= $row['created_at'] ?></td>
            <td>
                <?php if($row['status'] == 'pending'){ ?>
                    <a href="manage_requests.php?action=accept&request_id=<?= $row['id'] ?>" class="accept">Accept</a>
                    <a href="manage_requests.php?action=reject&request_id=<?= $row['id'] ?>" class="reject">Reject</a>
                <?php } else { echo ucfirst($row['status']); } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
