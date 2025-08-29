<?php /* ======================= donate.php ======================= */ ?>
<?php
// donate.php – accepts POST from index.html modal and dashboard button
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('index.html#emergency'); }

$donor_name = trim($_POST['donor_name'] ?? '');
$blood_type = trim($_POST['blood_type'] ?? '');
$units      = (int)($_POST['units'] ?? 0);
$donated_on = $_POST['donated_on'] ?? date('Y-m-d');
$hospital_name = trim($_POST['hospital_name'] ?? '');
$remarks    = trim($_POST['remarks'] ?? '');

if (!$donor_name || !$blood_type || $units <= 0 || !$hospital_name) {
    $_SESSION['flash'] = 'Please fill all required fields.';
    redirect('index.html#emergency');
}

$user_id = null;
if (current_user()) { $user_id = current_user()['id']; }

// Attempt to infer hospital_city from users table if hospital exists
$hospital_city = null;
$stmtH = $mysqli->prepare('SELECT city FROM users WHERE user_type="hospital" AND fullname=? LIMIT 1');
$stmtH->bind_param('s', $hospital_name);
$stmtH->execute(); $resH = $stmtH->get_result();
if ($rowH = $resH->fetch_assoc()) { $hospital_city = $rowH['city']; }
$stmtH->close();

$stmt = $mysqli->prepare('INSERT INTO donations (user_id, donor_name, blood_type, units, donated_on, hospital_name, hospital_city, remarks) VALUES (?,?,?,?,?,?,?,?)');
$stmt->bind_param('ississss', $user_id, $donor_name, $blood_type, $units, $donated_on, $hospital_name, $hospital_city, $remarks);

if ($stmt->execute()) {
    $stmt->close();
    // Award points if logged-in individual
    if ($user_id) {
        $u = fetch_user_by_id($user_id);
        if ($u && $u['user_type'] === 'individual') {
            $pts = blood_points_for($blood_type, $units);
            $stmt2 = $mysqli->prepare('UPDATE users SET points = points + ? WHERE id=?');
            $stmt2->bind_param('ii', $pts, $user_id); $stmt2->execute(); $stmt2->close();
            // Refresh session user
            save_session_user(fetch_user_by_id($user_id));
            $_SESSION['flash'] = 'Donation recorded. You earned ' . $pts . ' points.';
        } else {
            $_SESSION['flash'] = 'Donation recorded successfully.';
        }
    } else {
        $_SESSION['flash'] = 'Donation recorded successfully.';
    }
    // Route back smartly
    if (current_user() && is_hospital()) redirect('dashboard.php');
    if (current_user() && is_individual()) redirect('profile.php');
    redirect('index.html#home');
} else {
    $_SESSION['flash'] = 'Failed to record donation: ' . e($stmt->error);
    redirect('index.html#emergency');
}
?>


