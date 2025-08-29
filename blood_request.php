<?php /* ======================= blood_request.php ======================= */ ?>
<?php
require_once __DIR__ . '/auth.php';
require_hospital();
$u = current_user();

$action = $_POST['action'] ?? '';

if ($action === 'create') {
    $blood_type = $_POST['blood_type'] ?? '';
    $units_needed = (int)($_POST['units_needed'] ?? 0);
    $needed_by = $_POST['needed_by'] ?? null;
    if (!$blood_type || $units_needed <= 0 || !$needed_by) {
        $_SESSION['flash'] = 'Please fill all fields for a request.';
        redirect('dashboard.php');
    }
    $stmt = $mysqli->prepare('INSERT INTO blood_requests (hospital_user_id, blood_type, units_needed, needed_by) VALUES (?,?,?,?)');
    $stmt->bind_param('isis', $u['id'], $blood_type, $units_needed, $needed_by);
    if ($stmt->execute()) {
        $_SESSION['flash'] = 'Request posted.';
    } else {
        $_SESSION['flash'] = 'Failed to post request: ' . e($stmt->error);
    }
    $stmt->close();
    redirect('dashboard.php');
}

if ($action === 'cancel' || $action === 'fulfil') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id <= 0) redirect('dashboard.php');
    $new = $action === 'cancel' ? 'cancelled' : 'fulfilled';
    $stmt = $mysqli->prepare('UPDATE blood_requests SET status=? WHERE id=? AND hospital_user_id=?');
    $stmt->bind_param('sii', $new, $id, $u['id']);
    $stmt->execute();
    $_SESSION['flash'] = ($stmt->affected_rows>0 ? 'Updated request.' : 'No changes made.');
    $stmt->close();
    redirect('dashboard.php');
}

redirect('dashboard.php');
?>


