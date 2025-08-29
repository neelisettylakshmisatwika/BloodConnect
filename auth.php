<?php /* ======================= auth.php ======================= */ ?>
<?php
// auth.php
require_once __DIR__ . '/db.php';

function require_login() {
    if (!current_user()) { redirect('index.html#login'); }
}

function require_hospital() {
    require_login();
    if (!is_hospital()) { redirect('profile.php'); }
}

function require_individual() {
    require_login();
    if (!is_individual()) { redirect('dashboard.php'); }
}
?>


