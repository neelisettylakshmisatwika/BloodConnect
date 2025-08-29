<?php /* ======================= login.php ======================= */ ?>
<?php
// login.php
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.html#login');
}

$usertype = $_POST['usertype'] ?? ''; // hospital or individual
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $mysqli->prepare('SELECT * FROM users WHERE email=? LIMIT 1');
$stmt->bind_param('s', $email);
$stmt->execute(); $res = $stmt->get_result(); $user = $res->fetch_assoc(); $stmt->close();

if (!$user || !verify_password($password, $user['password_hash'])) {
    $_SESSION['flash'] = 'Invalid credentials.';
    redirect('index.html#login');
}

// Optional gate: if usertype selected doesn't match account type, still allow but route by actual type
save_session_user($user);
$_SESSION['flash'] = 'Welcome back, ' . e($user['fullname']) . '!';

if ($user['user_type'] === 'hospital') {
    redirect('dashboard.php');
} else {
    redirect('profile.php');
}
?>


